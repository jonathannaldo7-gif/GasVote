@props(['event'])

@php
    $isFinished = $event['status'] === 'selesai';
    $totalVotes = collect($event['candidates'])->sum('votes');
@endphp

<article class="rounded-[18px] bg-white p-2.5" data-event-card data-status="{{ $event['status'] }}" data-title="{{ $event['title'] }}">
    <img src="{{ asset($event['banner']) }}" alt="Banner event {{ $event['title']  }}: {{ $event['tagline'] }}" class="block aspect-[185/79] w-full rounded-xl object-cover" loading="lazy">

    <div class="px-2 pt-2.5 pb-2">
        <p class="text-[10px] text-muted">{{ $event['date'] }}</p>
        <h3 class="mt-1.5 text-[17px] leading-tight font-bold">{{ $event['title'] }}</h3>
        <p class="mt-3 text-[10px] text-muted">
            {{ count($event['candidates']) }} kandidat <span class="mx-1.5" aria-hidden="true">·</span> {{ number_format($totalVotes, 0, ',', '.') }} suara
        </p>

        <a href="{{ $isFinished ? route('events.results', $event['slug']) : route('events.show', $event['slug']) }}" class="mt-3 flex items-center justify-between text-brand">
            <span class="text-[11px] font-bold">{{ $isFinished ? 'Lihat hasil akhir' : 'Lihat event' }}</span>
            <x-icon-arrow class="size-3" />
        </a>
    </div>
</article>
