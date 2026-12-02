<?php

namespace App\Http\Controllers;

use App\Models\DataPackage;
use App\Models\Purchase;
use App\Models\User;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    /**
     * Tampilkan halaman pilihan paket data Telkomsel.
     */
    public function index(): View
    {
        $userData = GasVoteData::resolveUserData();

        return view('packages.index', [
            'user' => $userData,
            'packages' => GasVoteData::packages(),
            'steps' => config('gasvote.buy_steps'),
            'defaultPhone' => $userData['phone'],
        ]);
    }

    /**
     * Tampilkan halaman checkout default dengan paket rekomendasi 25 GB.
     */
    public function checkout(Request $request): View
    {
        return $this->show($request, '25-gb');
    }

    /**
     * Tampilkan alur checkout pembelian untuk paket data yang dipilih.
     */
    public function show(Request $request, string $slug): View
    {
        $package = GasVoteData::findPackageBySlug($slug);

        abort_if($package === null, 404);

        $userData = GasVoteData::resolveUserData();
        $phone = $request->string('phone')->trim()->toString();

        return view('packages.show', [
            'user' => $userData,
            'package' => $package,
            'phone' => $phone !== '' ? $phone : $userData['phone'],
        ]);
    }

    /**
     * Buat transaksi pembelian paket data baru (status menunggu) untuk demo pembayaran.
     */
    public function storeCheckout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || $user->isAdmin()) {
            return redirect()->route('login')
                ->with('status', 'Silakan masuk sebagai pengguna untuk menyelesaikan pembelian paket data.');
        }

        $validated = $request->validate([
            'package_slug' => ['required', 'string'],
            'phone' => ['required', 'string', 'min:8', 'max:30'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'payment_method' => ['required', 'in:QRIS,Virtual account'],
            'payment_bank' => ['nullable', 'in:BCA,BNI,BRI,Mandiri'],
        ]);

        $package = DataPackage::query()
            ->where('slug', $validated['package_slug'])
            ->where('is_active', true)
            ->firstOrFail();

        $quantity = (int) $validated['quantity'];
        $paymentMethod = $validated['payment_method'];
        $paymentBank = $paymentMethod === 'Virtual account'
            ? ($validated['payment_bank'] ?: 'BCA')
            : null;

        $prefix = 'INV-'.now('Asia/Jakarta')->format('Ymd').'-';
        $sequence = Purchase::query()->where('invoice_number', 'like', "{$prefix}%")->count() + 1;
        $invoiceNumber = $prefix.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);

        while (Purchase::query()->where('invoice_number', $invoiceNumber)->exists()) {
            $sequence++;
            $invoiceNumber = $prefix.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
        }

        $cleanDigits = preg_replace('/\D+/', '', $validated['phone']) ?: '081234567890';
        $bankPrefix = match ($paymentBank) {
            'BNI' => '8808',
            'BRI' => '8810',
            'Mandiri' => '8890',
            default => '8801',
        };

        $paymentCode = $paymentMethod === 'QRIS'
            ? 'QRIS-GV-'.Str::upper(Str::random(10))
            : $bankPrefix.$cleanDigits;

        $purchase = Purchase::query()->create([
            'invoice_number' => $invoiceNumber,
            'user_id' => $user->id,
            'data_package_id' => $package->id,
            'phone' => trim($validated['phone']),
            'quantity' => $quantity,
            'unit_price' => $package->price,
            'total_amount' => $package->price * $quantity,
            'bonus_votes' => $package->bonus_votes * $quantity,
            'payment_method' => $paymentMethod,
            'payment_bank' => $paymentBank,
            'payment_code' => $paymentCode,
            'status' => 'menunggu',
            'paid_at' => null,
            'expires_at' => now()->addMinutes(30),
        ]);

        if (blank($user->phone)) {
            $user->update(['phone' => trim($validated['phone'])]);
        }

        return redirect()->route('payments.show', $purchase->invoice_number);
    }

    /**
     * Tampilkan halaman instruksi & konfirmasi pembayaran demo (QRIS / Virtual Account).
     */
    public function showPayment(string $invoice): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->route('login')
                ->with('status', 'Silakan masuk untuk melihat halaman pembayaran.');
        }

        $purchase = Purchase::query()
            ->with(['dataPackage', 'user'])
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        if (! $user->isAdmin() && $purchase->user_id !== $user->id) {
            abort(403);
        }

        return view('packages.payment', [
            'user' => GasVoteData::resolveUserData(),
            'purchase' => $purchase,
        ]);
    }

    /**
     * Konfirmasi pembayaran demo: ubah status menjadi lunas dan tambahkan bonus suara ke saldo user.
     */
    public function confirmPayment(string $invoice): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        $purchase = DB::transaction(function () use ($invoice, $user): Purchase {
            $lockedPurchase = Purchase::query()
                ->with('user')
                ->where('invoice_number', $invoice)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $user->isAdmin() && $lockedPurchase->user_id !== $user->id) {
                abort(403);
            }

            if ($lockedPurchase->status !== 'lunas') {
                $lockedPurchase->update([
                    'status' => 'lunas',
                    'paid_at' => now(),
                ]);

                $owner = User::query()
                    ->whereKey($lockedPurchase->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $owner->increment('vote_balance', $lockedPurchase->bonus_votes);
            }

            return $lockedPurchase;
        });

        return redirect()->route('history.index')
            ->with('history_status', "Pembayaran {$purchase->invoice_number} lunas! Kuota dikirim ke {$purchase->phone} dan +{$purchase->bonus_votes} suara masuk ke dompetmu.");
    }
}
