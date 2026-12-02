<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\User;
use App\Models\VoteTransaction;
use App\Models\VotingEvent;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Tampilkan halaman daftar event voting.
     */
    public function index(): View
    {
        $events = GasVoteData::events();

        return view('events.index', [
            'user' => GasVoteData::resolveUserData(),
            'events' => $events,
            'filters' => config('gasvote.event_filters'),
            'ongoingCount' => collect($events)->where('status', 'berlangsung')->count(),
            'finishedCount' => collect($events)->where('status', 'selesai')->count(),
            'totalVotes' => collect($events)->sum(
                fn (array $event): int => collect($event['candidates'])->sum('votes')
            ),
        ]);
    }

    /**
     * Tampilkan detail event dan halaman voting.
     */
    public function show(string $slug): View
    {
        return view('events.show', [
            'user' => GasVoteData::resolveUserData(),
            'event' => $this->findEvent($slug),
        ]);
    }

    /**
     * Tampilkan hasil akhir event yang sudah selesai.
     */
    public function results(string $slug): View|RedirectResponse
    {
        $event = $this->findEvent($slug);

        if ($event['status'] !== 'selesai') {
            return redirect()->route('events.show', $slug);
        }

        return view('events.results', ['event' => $event]);
    }

    /**
     * Kirim dukungan suara ke kandidat dan simpan ke database secara atomik.
     */
    public function vote(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User || $user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Silakan masuk sebagai pengguna terlebih dahulu untuk mengirim suara.',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login')
                ->with('status', 'Silakan masuk terlebih dahulu untuk mengirim suara.');
        }

        $validated = $request->validate([
            'candidate_id' => ['nullable', 'integer'],
            'candidate_number' => ['nullable', 'string', 'max:10'],
            'votes' => ['required', 'integer', 'min:1'],
        ]);

        $eventModel = VotingEvent::query()->where('slug', $slug)->first();

        if ($eventModel === null || $eventModel->status !== 'berlangsung') {
            $message = 'Event ini sedang tidak menerima voting.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->withErrors(['votes' => $message]);
        }

        $votesToCast = (int) $validated['votes'];

        $result = DB::transaction(function () use ($user, $eventModel, $validated, $votesToCast): array {
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->vote_balance < $votesToCast) {
                return ['error' => 'Saldo suara tidak mencukupi. Silakan beli paket data terlebih dahulu.'];
            }

            $candidateQuery = Candidate::query()
                ->where('voting_event_id', $eventModel->id)
                ->lockForUpdate();

            if (! empty($validated['candidate_id'])) {
                $candidateQuery->whereKey($validated['candidate_id']);
            } elseif (! empty($validated['candidate_number'])) {
                $candidateQuery->where('number', $validated['candidate_number']);
            }

            $candidate = $candidateQuery->first();

            if ($candidate === null) {
                return ['error' => 'Kandidat tidak ditemukan untuk event ini.'];
            }

            $lockedUser->decrement('vote_balance', $votesToCast);
            $candidate->increment('votes_count', $votesToCast);

            VoteTransaction::query()->create([
                'user_id' => $lockedUser->id,
                'voting_event_id' => $eventModel->id,
                'candidate_id' => $candidate->id,
                'votes' => $votesToCast,
            ]);

            return [
                'balance' => $lockedUser->fresh()->vote_balance,
                'candidate_name' => $candidate->name,
                'candidate_number' => $candidate->number,
            ];
        });

        if (isset($result['error'])) {
            return $request->expectsJson()
                ? response()->json(['message' => $result['error']], 422)
                : back()->withErrors(['votes' => $result['error']]);
        }

        $livePayload = $this->buildLivePayload($slug);

        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'message' => "{$votesToCast} suara berhasil dikirim ke {$result['candidate_number']} · {$result['candidate_name']}!",
                'balance' => $result['balance'],
            ], $livePayload));
        }

        return redirect()->route('events.show', $slug)
            ->with('vote_status', "{$votesToCast} suara berhasil dikirim ke {$result['candidate_name']}!");
    }

    /**
     * Endpoint JSON real-time untuk papan klasemen dan waktu pembaruan event.
     */
    public function live(string $slug): JsonResponse
    {
        return response()->json($this->buildLivePayload($slug));
    }

    /**
     * @return array<string, mixed>
     */
    private function findEvent(string $slug): array
    {
        $event = GasVoteData::findEventBySlug($slug);

        abort_if($event === null, 404);

        return $event;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildLivePayload(string $slug): array
    {
        $event = $this->findEvent($slug);
        $sorted = collect($event['candidates'])->sortByDesc('votes')->values();
        $totalVotes = (int) $sorted->sum('votes');

        return [
            'total_votes' => $totalVotes,
            'updated_at' => now('Asia/Jakarta')->format('H.i').' WIB',
            'ends_at_iso' => $event['ends_at_iso'] ?? null,
            'candidates' => $sorted->map(fn (array $candidate, int $index): array => [
                'id' => $candidate['id'] ?? null,
                'number' => $candidate['number'] ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'name' => $candidate['name'],
                'votes' => (int) $candidate['votes'],
                'percentage' => $totalVotes > 0 ? (int) round(((int) $candidate['votes']) / $totalVotes * 100) : 0,
                'image' => asset($candidate['image'] ?? 'images/candidate-nara.png'),
                'theme' => $candidate['theme'] ?? ['lavender', 'peach', 'lime'][$index % 3],
            ])->all(),
        ];
    }
}
