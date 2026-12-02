<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    /**
     * Tampilkan halaman riwayat pembelian paket data GasVote.
     */
    public function __invoke(): View
    {
        $userData = GasVoteData::resolveUserData();
        $historyData = config('gasvote.purchase_history');
        $user = Auth::user();

        if ($user instanceof User && ! $user->isAdmin() && GasVoteData::hasTable('purchases')) {
            $purchases = Purchase::query()
                ->with('dataPackage')
                ->where('user_id', $user->id)
                ->latest('created_at')
                ->get();

            $paidCount = $purchases->where('status', 'lunas')->count();
            $pendingCount = $purchases->where('status', 'menunggu')->count();
            $totalBonus = (int) $purchases->where('status', 'lunas')->sum('bonus_votes');

            $historyData = [
                'stats' => [
                    ['label' => 'Pembelian berhasil', 'value' => "{$paidCount} transaksi", 'highlighted' => true],
                    ['label' => 'Menunggu pembayaran', 'value' => "{$pendingCount} transaksi", 'highlighted' => false],
                    ['label' => 'Total bonus diterima', 'value' => number_format($totalBonus, 0, ',', '.').' suara', 'highlighted' => false],
                ],
                'transactions' => $purchases->map(fn (Purchase $purchase): array => [
                    'invoice' => $purchase->invoice_number,
                    'datetime' => $purchase->formattedDatetime(),
                    'package_slug' => $purchase->dataPackage?->slug ?? '25-gb',
                    'package_name' => $purchase->dataPackage !== null
                        ? "{$purchase->dataPackage->provider} {$purchase->dataPackage->quota}"
                        : 'Telkomsel 25 GB',
                    'package_detail' => $purchase->dataPackage?->detail ?? '30 hari · Kuota nasional',
                    'phone' => $purchase->phone,
                    'total' => $purchase->total_amount,
                    'status' => $purchase->status,
                    'status_label' => $purchase->status === 'menunggu' ? 'Menunggu' : 'Lunas',
                    'bonus_label' => $purchase->status === 'menunggu'
                        ? "+{$purchase->bonus_votes} suara*"
                        : "+{$purchase->bonus_votes} suara",
                ])->all(),
            ];
        }

        return view('history.index', array_merge(
            ['user' => $userData],
            $historyData,
        ));
    }
}
