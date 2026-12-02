@php
    $firstCandidate = $event['candidates'][0];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event['title'] }} — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="events" />

    <main class="mx-auto max-w-[1366px] px-5 pt-7 lg:px-[60px]">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#64748B]">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 hover:text-auth-brand">
                <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Semua event
            </a>
            <span aria-hidden="true">/</span>
            <span>{{ $event['title'] }}</span>
        </nav>

        <section class="mt-5 flex flex-col justify-between gap-6 lg:flex-row lg:items-start" aria-labelledby="event-title">
            <div>
                <span class="inline-flex h-[30px] min-w-[140px] items-center gap-2 rounded-full bg-[#D7F579] px-3.5 text-[11.5px] font-extrabold text-[#0F172A]">
                    <span class="size-2 rounded-full bg-[#0F172A]" aria-hidden="true"></span>
                    {{ $event['status'] === 'selesai' ? 'Selesai' : 'Berlangsung' }}
                </span>

                <h1 id="event-title" class="mt-4 text-[36px] leading-[1.12] font-extrabold tracking-tight text-[#0F172A] lg:text-[46px]">
                    {{ $event['title'] }}
                </h1>

                <p class="mt-3 text-[15px] text-[#64748B]">{{ $event['description'] }}</p>
            </div>

            <aside class="w-full shrink-0 rounded-[22px] bg-auth-panel px-6 py-5 sm:w-[272px]" aria-label="Batas waktu voting">
                <p class="text-[10px] font-bold tracking-wider text-auth-brand uppercase">VOTING DITUTUP DALAM</p>
                <p class="mt-2 text-[26px] leading-tight font-extrabold text-[#0F172A]" data-live-countdown data-ends-at="{{ $event['ends_at_iso'] ?? '' }}">{{ $event['countdown'] ?? '14h : 08j : 32m' }}</p>
                <p class="mt-2.5 text-[11px] text-[#64748B]">{{ $event['countdown_period'] ?? ($event['date'].' · 23.59 WIB') }}</p>
            </aside>
        </section>

        <section
            class="mt-10 grid gap-9 lg:grid-cols-[minmax(0,1fr)_365px] lg:items-start"
            data-event-voting-root
            data-vote-endpoint="{{ route('events.vote', $event['slug']) }}"
            data-live-endpoint="{{ route('events.live', $event['slug']) }}"
            data-csrf="{{ csrf_token() }}"
            aria-labelledby="candidates-heading"
        >
            <div>
                <h2 id="candidates-heading" class="text-[24px] font-extrabold text-[#0F172A]">Kenalan dengan para jagoan</h2>
                <p class="mt-2 text-xs text-[#64748B]">
                    {{ count($event['candidates']) }} kandidat
                    <span class="mx-1.5" aria-hidden="true">·</span>
                    Pilih satu untuk mulai mendukung
                </p>

                <div class="mt-5 grid gap-4 sm:grid-cols-3" data-candidate-grid>
                    @foreach ($event['candidates'] as $candidate)
                        <x-events.candidate-card :candidate="$candidate" :index="$loop->index" :selected="$loop->first" />
                    @endforeach
                </div>
            </div>

            <x-events.vote-panel :user="$user" :initialCandidate="$firstCandidate" />
        </section>

        <x-events.leaderboard :event="$event" />
    </main>

    <x-dashboard.footer />
</body>
</html>
