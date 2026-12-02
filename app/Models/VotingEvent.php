<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable(['code', 'slug', 'title', 'description', 'tagline', 'banner', 'status', 'date_label', 'starts_at', 'ends_at'])]
class VotingEvent extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Candidate, $this>
     */
    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class)->orderBy('number');
    }

    /**
     * @return HasMany<VoteTransaction, $this>
     */
    public function voteTransactions(): HasMany
    {
        return $this->hasMany(VoteTransaction::class);
    }

    /**
     * Hitung format hitung mundur saat ini menuju penutupan event.
     */
    public function formattedCountdown(): string
    {
        if ($this->status === 'selesai' || $this->ends_at === null) {
            return '00h : 00j : 00m';
        }

        $now = now();

        if ($this->ends_at->isPast()) {
            return '00h : 00j : 00m';
        }

        $diffSeconds = (int) $now->diffInSeconds($this->ends_at);
        $days = intdiv($diffSeconds, 86400);
        $hours = intdiv($diffSeconds % 86400, 3600);
        $minutes = intdiv($diffSeconds % 3600, 60);

        return sprintf('%02dh : %02dj : %02dm', $days, $hours, $minutes);
    }

    /**
     * Konversi model event beserta kandidat menjadi array tampilan GasVote.
     *
     * @return array<string, mixed>
     */
    public function toViewArray(): array
    {
        $candidates = $this->candidates->map(fn (Candidate $candidate): array => [
            'id' => $candidate->id,
            'number' => $candidate->number,
            'name' => $candidate->name,
            'bio' => $candidate->bio ?? '',
            'votes' => $candidate->votes_count,
            'image' => $candidate->image,
            'theme' => $candidate->theme,
        ])->all();

        $latestVoteAt = $this->voteTransactions()->latest('created_at')->value('created_at');
        $updatedAt = $latestVoteAt !== null
            ? Carbon::parse($latestVoteAt)->timezone('Asia/Jakarta')->format('H.i').' WIB'
            : now('Asia/Jakarta')->format('H.i').' WIB';

        return [
            'id' => $this->id,
            'code' => $this->code,
            'slug' => $this->slug,
            'status' => $this->status,
            'banner' => $this->banner,
            'tagline' => $this->tagline,
            'date' => $this->date_label,
            'title' => $this->title,
            'description' => $this->description,
            'countdown' => $this->formattedCountdown(),
            'ends_at_iso' => $this->ends_at?->toIso8601String(),
            'countdown_period' => $this->date_label.' · 23.59 WIB',
            'updated_at' => $updatedAt,
            'start_date' => $this->starts_at?->format('d / m / Y') ?? '01 / 12 / 2026',
            'end_date' => $this->ends_at?->format('d / m / Y') ?? '15 / 12 / 2026',
            'candidates' => $candidates,
        ];
    }
}
