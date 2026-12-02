@props(['event'])

<article class="flex min-h-[212px] flex-col justify-between gap-6 rounded-[24px] bg-white px-7 py-5 sm:flex-row sm:items-center">
    <div>
        <p class="inline-flex items-center gap-2 text-[10.5px] font-extrabold tracking-wider text-auth-brand uppercase">
            <span class="size-2 rounded-full bg-auth-brand" aria-hidden="true"></span>
            {{ $event['badge'] }}
        </p>

        <h2 class="mt-2.5 text-[24px] leading-tight font-extrabold text-[#0F172A] lg:text-[26px]">{{ $event['title'] }}</h2>
        <p class="mt-2.5 text-xs text-[#64748B]">{{ $event['meta'] }}</p>
        <p class="mt-1.5 text-xs text-[#64748B]">{{ $event['period'] }}</p>

        <a href="{{ route('events.show', $event['slug']) }}" class="mt-4 inline-flex h-[44px] w-[196px] items-center justify-center gap-2 rounded-xl bg-auth-brand px-6 text-xs font-bold text-white shadow-[0_6px_16px_-4px_rgba(112,80,206,0.4)] transition hover:bg-auth-brand/90">
            Mulai voting
            <x-icon-arrow class="size-2.5" />
        </a>
    </div>

    <div class="mx-auto flex h-[186px] w-[166px] shrink-0 items-end justify-center overflow-hidden rounded-[18px] bg-[#E0D2F2] sm:mx-0">
        <img src="{{ asset($event['image']) }}" alt="Kandidat {{ $event['title'] }}" class="h-full w-full object-cover object-top" width="351" height="405">
    </div>
</article>
