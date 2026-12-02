<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Models\VotingEvent;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan dashboard administrator GasVote.
     */
    public function __invoke(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $todayWib = now('Asia/Jakarta');
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $dateLabel = sprintf(
            '%s, %d %s %s',
            $days[(int) $todayWib->format('w')],
            (int) $todayWib->format('j'),
            $months[(int) $todayWib->format('n')],
            $todayWib->format('Y'),
        );

        $paidRevenue = 0;
        $paidCount = 0;
        $recentPurchases = [];
        $buckets = [
            ['label' => '00–08 WIB', 'value' => 0, 'highlighted' => false],
            ['label' => '08–10 WIB', 'value' => 0, 'highlighted' => false],
            ['label' => '10–12 WIB', 'value' => 0, 'highlighted' => false],
            ['label' => '12–23.59 WIB', 'value' => 0, 'highlighted' => true],
        ];

        if (GasVoteData::hasTable('purchases')) {
            $paidPurchases = Purchase::query()->where('status', 'lunas')->get();
            $paidRevenue = (int) $paidPurchases->sum('total_amount');
            $paidCount = $paidPurchases->count();

            foreach ($paidPurchases as $purchase) {
                $hour = (int) ($purchase->paid_at ?? $purchase->created_at ?? now())->timezone('Asia/Jakarta')->format('G');

                if ($hour < 8) {
                    $buckets[0]['value']++;
                } elseif ($hour < 10) {
                    $buckets[1]['value']++;
                } elseif ($hour < 12) {
                    $buckets[2]['value']++;
                } else {
                    $buckets[3]['value']++;
                }
            }

            $recent = Purchase::query()
                ->with(['user', 'dataPackage'])
                ->latest('created_at')
                ->limit(10)
                ->get();

            $recentPurchases = $recent->map(fn (Purchase $purchase): array => [
                'invoice' => $purchase->invoice_number,
                'buyer_name' => $purchase->user?->name ?? 'Pengguna GasVote',
                'buyer_email' => $purchase->user?->email ?? '-',
                'package' => $purchase->dataPackage !== null
                    ? "{$purchase->dataPackage->provider} {$purchase->dataPackage->quota}"
                    : 'Telkomsel 25 GB',
                'phone' => $purchase->phone,
                'amount' => $purchase->total_amount,
                'time' => ($purchase->paid_at ?? $purchase->created_at ?? now())->timezone('Asia/Jakarta')->format('H.i').' WIB',
                'status' => $purchase->status,
                'status_label' => $purchase->status === 'menunggu' ? 'Menunggu' : 'Lunas',
                'bonus_label' => $purchase->status === 'menunggu'
                    ? "{$purchase->bonus_votes} setelah lunas"
                    : "+{$purchase->bonus_votes} suara",
            ])->all();
        }

        $formattedRevenue = $paidRevenue >= 1000000
            ? 'Rp'.number_format($paidRevenue / 1000000, 2, ',', '.').' jt'
            : 'Rp'.number_format($paidRevenue, 0, ',', '.');

        $ongoingCount = 0;
        $totalEventCount = 0;
        $featuredEventVotes = 0;
        $featuredEventCandidates = 0;
        $featuredEventTitle = 'Community Heroes';
        $ongoingEvents = [];

        if (GasVoteData::hasTable('voting_events') && GasVoteData::hasTable('candidates')) {
            $allEvents = VotingEvent::query()->with('candidates')->orderBy('id')->get();
            $totalEventCount = $allEvents->count();
            $ongoing = $allEvents->where('status', 'berlangsung')->values();
            $ongoingCount = $ongoing->count();

            $featured = $allEvents->firstWhere('slug', 'community-heroes-2026') ?? $ongoing->first() ?? $allEvents->first();

            if ($featured !== null) {
                $featuredEventVotes = (int) $featured->candidates->sum('votes_count');
                $featuredEventCandidates = $featured->candidates->count();
                $featuredEventTitle = preg_replace('/\s+\d{4}$/', '', $featured->title) ?: $featured->title;
            }

            $ongoingEvents = $ongoing->map(fn (VotingEvent $event): array => [
                'slug' => $event->slug,
                'title' => $event->title,
                'meta' => number_format((int) $event->candidates->sum('votes_count'), 0, ',', '.')." suara · {$event->candidates->count()} kandidat",
            ])->all();
        }

        return view('admin.dashboard', [
            'admin' => [
                'name' => $user->name,
                'first_name' => $user->firstName(),
                'email' => $user->email,
            ],
            'date_label' => $dateLabel,
            'stats' => [
                [
                    'label' => 'Pendapatan lunas hari ini',
                    'value' => $formattedRevenue,
                    'caption' => 'Dari pembelian paket data',
                    'highlighted' => true,
                ],
                [
                    'label' => 'Transaksi lunas hari ini',
                    'value' => (string) $paidCount,
                    'caption' => 'Paket berhasil diproses',
                    'highlighted' => false,
                ],
                [
                    'label' => 'Event berlangsung',
                    'value' => (string) $ongoingCount,
                    'caption' => "Dari {$totalEventCount} event keseluruhan",
                    'highlighted' => false,
                ],
                [
                    'label' => "Suara {$featuredEventTitle}",
                    'value' => number_format($featuredEventVotes, 0, ',', '.'),
                    'caption' => "{$featuredEventCandidates} kandidat berpartisipasi",
                    'highlighted' => false,
                ],
            ],
            'chart' => [
                'title' => 'Transaksi lunas hari ini',
                'subtitle' => "Total {$paidCount} transaksi · berdasarkan waktu pembayaran",
                'bars' => $buckets,
            ],
            'ongoing_events' => $ongoingEvents,
            'recent_purchases' => $recentPurchases,
        ]);
    }
}
