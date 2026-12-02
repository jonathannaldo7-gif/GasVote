<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\User;
use App\Models\VoteTransaction;
use App\Models\VotingEvent;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AdminAuditController extends Controller
{
    /**
     * Tampilkan halaman audit riwayat voting administrator GasVote.
     */
    public function __invoke(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            return redirect()->route('admin.login');
        }

        $totalVotes = 0;
        $uniqueVoters = 0;
        $totalCount = 0;
        $records = [];
        $eventOptions = ['Semua event'];
        $candidateOptions = ['Semua kandidat'];

        if (GasVoteData::hasTable('voting_events')) {
            $eventOptions = array_merge(
                ['Semua event'],
                VotingEvent::query()->orderBy('id')->pluck('title')->all(),
            );
        }

        if (GasVoteData::hasTable('candidates')) {
            $candidateOptions = array_merge(
                ['Semua kandidat'],
                Candidate::query()->orderBy('name')->distinct()->pluck('name')->all(),
            );
        }

        if (GasVoteData::hasTable('vote_transactions')) {
            $transactions = VoteTransaction::query()
                ->with(['user', 'votingEvent', 'candidate'])
                ->latest('created_at')
                ->get();

            $totalVotes = (int) $transactions->sum('votes');
            $uniqueVoters = $transactions->pluck('user_id')->unique()->count();
            $totalCount = $transactions->count();

            $months = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];

            $records = $transactions->map(function (VoteTransaction $vote) use ($months): array {
                $createdAt = ($vote->created_at ?? now())->timezone('Asia/Jakarta');
                $dateLabel = sprintf('%d %s %s', (int) $createdAt->format('j'), $months[(int) $createdAt->format('n')] ?? $createdAt->format('M'), $createdAt->format('Y'));
                $eventFull = $vote->votingEvent?->title ?? 'Event GasVote';
                $parts = explode(' ', $eventFull);
                $lastPart = end($parts);
                $eventYear = is_numeric($lastPart) ? $lastPart : $createdAt->format('Y');
                $eventTitle = is_numeric($lastPart) ? trim(implode(' ', array_slice($parts, 0, -1))) : $eventFull;

                return [
                    'voter_name' => $vote->user?->name ?? 'Pengguna GasVote',
                    'voter_email' => $vote->user?->email ?? '-',
                    'date' => $dateLabel,
                    'time' => $createdAt->format('H.i').' WIB',
                    'event_title' => $eventTitle,
                    'event_year' => $eventYear,
                    'event_full' => $eventFull,
                    'candidate' => $vote->candidate?->name ?? 'Kandidat',
                    'votes' => $vote->votes,
                ];
            })->all();
        }

        return view('admin.audit', [
            'admin' => [
                'name' => $user->name,
                'first_name' => $user->firstName(),
                'email' => $user->email,
            ],
            'stats' => [
                [
                    'label' => 'Total suara masuk',
                    'value' => number_format($totalVotes, 0, ',', '.'),
                    'caption' => 'Seluruh event aktif',
                    'highlighted' => true,
                ],
                [
                    'label' => 'Pemilih unik',
                    'value' => number_format($uniqueVoters, 0, ',', '.'),
                    'caption' => 'Sejak event dimulai',
                    'highlighted' => false,
                ],
                [
                    'label' => 'Transaksi voting',
                    'value' => number_format($totalCount, 0, ',', '.'),
                    'caption' => 'Sejak event dimulai',
                    'highlighted' => false,
                ],
            ],
            'event_options' => $eventOptions,
            'candidate_options' => $candidateOptions,
            'records' => $records,
            'total_records' => $totalCount,
        ]);
    }
}
