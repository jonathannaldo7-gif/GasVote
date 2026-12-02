<?php

namespace App\Support;

use App\Models\DataPackage;
use App\Models\Purchase;
use App\Models\User;
use App\Models\VoteTransaction;
use App\Models\VotingEvent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Throwable;

class GasVoteData
{
    /**
     * Periksa apakah tabel tersedia di koneksi database aktif.
     */
    public static function hasTable(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Ambil profil pengguna aktif untuk navbar dan halaman user.
     *
     * @return array{name: string, first_name: string, email: string, balance: int, phone: string}
     */
    public static function resolveUserData(): array
    {
        $userData = config('gasvote.dashboard.user');
        $userData['phone'] = '0812 3456 7890';

        $user = Auth::user();

        if ($user instanceof User && ! $user->isAdmin()) {
            return [
                'name' => $user->name,
                'first_name' => $user->firstName(),
                'email' => $user->email,
                'balance' => $user->vote_balance,
                'phone' => $user->phone ?: '0812 3456 7890',
            ];
        }

        return $userData;
    }

    /**
     * Ambil daftar paket data dari database atau fallback konfigurasi.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function packages(bool $landingOnly = false): array
    {
        if (self::hasTable('data_packages')) {
            $query = DataPackage::query()
                ->where('is_active', true)
                ->orderBy('recommended_order')
                ->orderBy('price');

            if ($landingOnly) {
                $query->where('is_featured_landing', true);
            }

            $rows = $query->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(fn (DataPackage $package): array => $package->toViewArray())->all();
            }
        }

        return $landingOnly ? config('gasvote.packages') : config('gasvote.buy_packages');
    }

    /**
     * Cari paket data berdasarkan slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findPackageBySlug(string $slug): ?array
    {
        if (self::hasTable('data_packages')) {
            $package = DataPackage::query()->where('slug', $slug)->first();

            if ($package !== null) {
                return $package->toViewArray();
            }
        }

        return collect(config('gasvote.buy_packages'))->firstWhere('slug', $slug)
            ?? collect(config('gasvote.packages'))->firstWhere('slug', $slug);
    }

    /**
     * Ambil daftar event voting beserta kandidat dari database atau fallback konfigurasi.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function events(): array
    {
        if (self::hasTable('voting_events') && self::hasTable('candidates')) {
            $rows = VotingEvent::query()
                ->with('candidates')
                ->orderBy('id')
                ->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(fn (VotingEvent $event): array => $event->toViewArray())->all();
            }
        }

        return config('gasvote.events');
    }

    /**
     * Cari event voting berdasarkan slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findEventBySlug(string $slug): ?array
    {
        if (self::hasTable('voting_events') && self::hasTable('candidates')) {
            $event = VotingEvent::query()
                ->with('candidates')
                ->where('slug', $slug)
                ->first();

            if ($event !== null) {
                return $event->toViewArray();
            }
        }

        return collect(config('gasvote.events'))->firstWhere('slug', $slug);
    }

    /**
     * Gabungkan aktivitas masuk (pembelian lunas) dan keluar (voting) milik pengguna.
     *
     * @return Collection<int, array{type: string, title: string, subtitle: string, wallet_subtitle: string, amount: string, status: string, time: string, timestamp: int}>
     */
    public static function userActivities(User $user): Collection
    {
        $items = collect();

        if (self::hasTable('vote_transactions')) {
            $votes = VoteTransaction::query()
                ->with(['votingEvent', 'candidate'])
                ->where('user_id', $user->id)
                ->latest('created_at')
                ->get();

            foreach ($votes as $vote) {
                $candidateName = $vote->candidate?->name ?? 'Kandidat';
                $eventTitle = $vote->votingEvent?->title ?? 'Event GasVote';
                $createdAt = ($vote->created_at ?? now())->timezone('Asia/Jakarta');

                $items->push([
                    'type' => 'out',
                    'title' => "Dukungan untuk {$candidateName}",
                    'dashboard_title' => 'Voting ke '.explode(' ', $candidateName)[0],
                    'subtitle' => $eventTitle,
                    'wallet_subtitle' => "{$eventTitle} · ".self::formatWibDateTime($createdAt),
                    'amount' => "-{$vote->votes} suara",
                    'status' => 'Terkirim',
                    'time' => $createdAt->format('H.i').' WIB',
                    'timestamp' => $createdAt->getTimestamp(),
                ]);
            }
        }

        if (self::hasTable('purchases')) {
            $paidPurchases = Purchase::query()
                ->with('dataPackage')
                ->where('user_id', $user->id)
                ->where('status', 'lunas')
                ->latest('paid_at')
                ->get();

            foreach ($paidPurchases as $purchase) {
                $packageName = $purchase->dataPackage !== null
                    ? "{$purchase->dataPackage->provider} {$purchase->dataPackage->quota}"
                    : 'Paket Telkomsel';
                $paidAt = ($purchase->paid_at ?? $purchase->created_at ?? now())->timezone('Asia/Jakarta');

                $items->push([
                    'type' => 'in',
                    'title' => "Pembelian {$packageName}",
                    'dashboard_title' => $packageName,
                    'subtitle' => 'Pembayaran lunas',
                    'wallet_subtitle' => "{$purchase->invoice_number} · ".self::formatWibDateTime($paidAt),
                    'amount' => "+{$purchase->bonus_votes} suara",
                    'status' => 'Lunas',
                    'time' => $paidAt->format('H.i').' WIB',
                    'timestamp' => $paidAt->getTimestamp(),
                ]);
            }
        }

        if ($user->exists) {
            $registeredAt = ($user->created_at ?? now())->timezone('Asia/Jakarta');

            $items->push([
                'type' => 'in',
                'title' => 'Bonus daftar akun',
                'dashboard_title' => 'Bonus daftar akun',
                'subtitle' => 'Hadiah pengguna baru',
                'wallet_subtitle' => 'Bonus registrasi akun · '.self::formatWibDateTime($registeredAt),
                'amount' => '+5 suara',
                'status' => 'Diterima',
                'time' => $registeredAt->format('H.i').' WIB',
                'timestamp' => $registeredAt->getTimestamp(),
            ]);
        }

        return $items->sortByDesc('timestamp')->values();
    }

    /**
     * Format tanggal & jam WIB (contoh: 1 Des 2026, 14.22 WIB).
     */
    public static function formatWibDateTime(Carbon $dateTime, string $separator = ', '): string
    {
        $wib = $dateTime->copy()->timezone('Asia/Jakarta');
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $month = $months[(int) $wib->format('n')] ?? $wib->format('M');

        return sprintf('%d %s %s%s%s WIB', (int) $wib->format('j'), $month, $wib->format('Y'), $separator, $wib->format('H.i'));
    }
}
