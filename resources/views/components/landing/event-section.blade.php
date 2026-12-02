@props(['events', 'filters'])

<section id="event-voting" class="mx-auto max-w-[1006px] scroll-mt-4 px-5 pt-10 md:px-11" aria-labelledby="event-voting-heading">
    <h2 id="event-voting-heading" class="text-[24px] leading-tight font-bold">Ada panggung untuk setiap jagoan.</h2>
    <p class="mt-3 text-[11px] text-muted">Pilih event favoritmu dan jadilah bagian dari ceritanya.</p>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2.5 text-[10px] font-bold" role="group" aria-label="Filter status event">
            @foreach ($filters as $key => $label)
                <button type="button" data-event-filter="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" @class([
                    'h-[30px] min-w-[100px] rounded-lg px-4',
                    'bg-ink text-white' => $loop->first,
                    'bg-white text-ink' => ! $loop->first,
                ])>{{ $label }}</button>
            @endforeach
        </div>

        <label class="relative block w-full sm:w-[242px]">
            <span class="sr-only">Cari event</span>
            <svg viewBox="0 0 16 16" class="pointer-events-none absolute top-1/2 left-3 size-3 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="7" cy="7" r="4.5"/><path d="M10.5 10.5L14 14"/></svg>
            <input type="search" data-event-search placeholder="Cari event seru..." class="h-[30px] w-full rounded-lg border-0 bg-white pr-3 pl-8 text-[10px] placeholder:text-muted focus:outline-2 focus:outline-brand">
        </label>
    </div>

    <div class="mt-4 grid gap-3 md:grid-cols-3 md:gap-[15px]" data-event-grid>
        @foreach ($events as $event)
            <x-landing.event-card :event="$event" />
        @endforeach
    </div>

    <p class="mt-5 hidden rounded-2xl bg-white p-6 text-center text-xs text-muted" data-event-empty>Belum ada event yang cocok. Coba filter atau kata kunci lain.</p>
</section>
