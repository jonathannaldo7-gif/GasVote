<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Voting — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="events" />

    <main class="mx-auto max-w-[1366px] px-5 pt-9 lg:px-[60px]">
        <section aria-labelledby="events-heading">
            <h1 id="events-heading" class="text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[40px]">
                Temukan panggung jagoanmu.
            </h1>
            <p class="mt-3 text-[15px] text-[#64748B]">
                Kenali kandidat, tentukan pilihan, dan jadikan suaramu berarti.
            </p>
        </section>

        <section class="mt-7 flex min-h-[60px] items-center rounded-2xl bg-auth-panel px-6 py-4" aria-label="Ringkasan statistik event">
            <div class="grid w-full gap-3 text-[13px] font-bold text-auth-brand sm:grid-cols-3">
                <p>{{ $ongoingCount }} event berlangsung</p>
                <p>{{ $finishedCount }} event selesai</p>
                <p>{{ number_format($totalVotes, 0, ',', '.') }} total suara</p>
            </div>
        </section>

        <section class="mt-8" aria-label="Daftar event voting">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-3 text-xs font-bold" role="group" aria-label="Filter status event">
                    @foreach ($filters as $key => $label)
                        <button
                            type="button"
                            data-event-filter="{{ $key }}"
                            data-inactive-class="text-[#64748B]"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            @class([
                                'h-[38px] min-w-[130px] rounded-xl px-5 transition',
                                'bg-ink text-white' => $loop->first,
                                'bg-white text-[#64748B] hover:text-[#0F172A]' => ! $loop->first,
                            ])
                        >{{ $label }}</button>
                    @endforeach
                </div>

                <label class="relative block w-full sm:w-[320px]">
                    <span class="sr-only">Cari event</span>
                    <svg viewBox="0 0 16 16" class="pointer-events-none absolute top-1/2 left-3.5 size-3.5 -translate-y-1/2 text-[#94A3B8]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="7" cy="7" r="4.5"/><path d="M10.5 10.5L14 14"/></svg>
                    <input type="search" data-event-search placeholder="Cari event seru..." class="h-[38px] w-full rounded-xl border-0 bg-white pr-4 pl-9 text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-2 focus:outline-auth-brand">
                </label>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-3" data-event-grid>
                @foreach ($events as $event)
                    <x-events.voting-card :event="$event" />
                @endforeach
            </div>

            <p class="mt-6 hidden rounded-2xl bg-white p-8 text-center text-xs text-[#64748B]" data-event-empty>
                Belum ada event yang cocok. Coba filter atau kata kunci lain.
            </p>
        </section>

        <p class="mt-9 text-xs text-[#64748B]">
            Belum punya suara?
            <a href="{{ route('packages.index') }}" class="hover:text-auth-brand hover:underline">Beli paket data Telkomsel</a>
            untuk mendapat bonus voting.
        </p>
    </main>

    <x-dashboard.footer />
</body>
</html>
