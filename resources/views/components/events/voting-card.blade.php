@props(['event'])

@php
    $isFinished = $event['status'] === 'selesai';
    $totalVotes = collect($event['candidates'])->sum('votes');
@endphp

<article class="rounded-[22px] bg-white p-3.5" data-event-card data-status="{{ $event['status'] }}" data-title="{{ $event['title'] }}">
    <img src="{{ asset($event['banner']) }}" alt="Banner event {{ $event['title'] }}: {{ $event['tagline'] }}" class="block aspect-[279/122] w-full rounded-[14px] object-cover">

    <div class="px-2.5 pt-4 pb-2">
        <p class="text-xs text-[#64748B]">{{ $event['date'] }}</p>
        <h2 class="mt-2 text-[21px] leading-tight font-extrabold text-[#0F172A]">{{ $event['title'] }}</h2>
        <p class="mt-3 text-xs text-[#64748B]">
            {{ count($event['candidates']) }} kandidat <span class="mx-1.5" aria-hidden="true">·</span> {{ number_format($totalVotes, 0, ',', '.') }} suara
        </p>

        <a href="{{ $isFinished ? route('events.results', $event['slug']) : route('events.show', $event['slug']) }}" class="mt-6 flex items-center justify-between text-auth-brand hover:opacity-85">
            <span class="text-[13px] font-bold">{{ $isFinished ? 'Lihat hasil akhir' : 'Lihat event' }}</span>
            <x-icon-arrow class="size-3.5" />
        </a>
    </div>
</article>
