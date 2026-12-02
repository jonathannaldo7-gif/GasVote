<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Models\VoteTransaction;
use App\Models\VotingEvent;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard pengguna GasVote.
     */
    public function __invoke(): View
    {
        $data = config('gasvote.dashboard');
        $user = Auth::user();

        if ($user instanceof User && ! $user->isAdmin()) {
            $data['user'] = GasVoteData::resolveUserData();
            $data['stats'][0]['value'] = (string) $user->vote_balance;

            if (GasVoteData::hasTable('purchases')) {
                $paidPurchases = Purchase::query()
                    ->with('dataPackage')
                    ->where('user_id', $user->id)
                    ->where('status', 'lunas')
                    ->get();

                $totalGb = $paidPurchases->sum(fn (Purchase $p): int => ($p->dataPackage?->gb ?? 0) * $p->quantity);
                $data['stats'][1]['value'] = (string) $paidPurchases->count();
                $data['stats'][1]['caption'] = "{$totalGb} GB total pembelian";
            }

            if (GasVoteData::hasTable('vote_transactions')) {
                $votes = VoteTransaction::query()->where('user_id', $user->id)->get();
                $totalSent = (int) $votes->sum('votes');
                $uniqueCandidates = $votes->pluck('candidate_id')->unique()->count();

                $data['stats'][2]['value'] = (string) $totalSent;
                $data['stats'][2]['caption'] = "suara untuk {$uniqueCandidates} kandidat";
            }

            $activities = GasVoteData::userActivities($user);

            if (GasVoteData::hasTable('purchases') || GasVoteData::hasTable('vote_transactions')) {
                $data['activities'] = $activities->take(3)->map(fn (array $item): array => [
                    'type' => $item['type'],
                    'title' => $item['dashboard_title'],
                    'subtitle' => $item['subtitle'],
                    'amount' => $item['amount'],
                    'time' => $item['time'],
                ])->all();
            }
        }

        if (GasVoteData::hasTable('voting_events') && GasVoteData::hasTable('candidates')) {
            $featured = VotingEvent::query()
                ->with('candidates')
                ->where('status', 'berlangsung')
                ->orderBy('id')
                ->first();

            if ($featured !== null) {
                $totalVotes = (int) $featured->candidates->sum('votes_count');
                $candidateCount = $featured->candidates->count();
                $topCandidate = $featured->candidates->sortByDesc('votes_count')->first();

                $data['featured_event'] = [
                    'slug' => $featured->slug,
                    'badge' => 'BERLANGSUNG',
                    'title' => $featured->title,
                    'meta' => "{$candidateCount} kandidat · ".number_format($totalVotes, 0, ',', '.').' suara masuk',
                    'period' => $featured->date_label,
                    'image' => $topCandidate?->image ?? 'images/candidate-nara.png',
                ];
            }
        }

        return view('dashboard.index', $data);
    }
}
