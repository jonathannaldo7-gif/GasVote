@php
    $candidates = collect($event['candidates'])->sortByDesc('votes')->values();
    $totalVotes = $candidates->sum('votes');
    $topVotes = $candidates->first()['votes'];
@endphp

<x-layouts.app :title="'Hasil akhir '.$event['title'].' — GasVote'">
    <section class="mx-auto max-w-[1006px] px-5 py-14 md:px-11">
        <a href="{{ route('home') }}#event-voting" class="text-xs font-bold text-brand">← Semua event</a>

        <p class="mt-5 text-xs text-muted">{{ $event['date'] }} · Selesai</p>
        <h1 class="mt-2 text-3xl font-extrabold">Hasil akhir {{ $event['title'] }}</h1>
        <p class="mt-3 text-sm text-muted">{{ count($candidates) }} kandidat · {{ number_format($totalVotes, 0, ',', '.') }} suara</p>

        <ol class="mt-8 grid gap-3">
            @foreach ($candidates as $candidate)
                <li class="rounded-2xl bg-white p-4">
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <p class="font-bold"><span class="mr-3 text-brand">#{{ $loop->iteration }}</span>{{ $candidate['name'] }}</p>
                        <p class="text-xs text-muted">{{ number_format($candidate['votes'], 0, ',', '.') }} suara · {{ number_format($candidate['votes'] / $totalVotes * 100, 1, ',', '.') }}%</p>
                    </div>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-lavender" role="presentation">
                        <div @class(['h-full rounded-full', 'bg-brand' => $loop->first, 'bg-lavender-soft' => ! $loop->first]) style="width: {{ round($candidate['votes'] / $topVotes * 100) }}%"></div>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
</x-layouts.app>
