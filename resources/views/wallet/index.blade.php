<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dompet Suara — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="wallet" />

    <main class="mx-auto max-w-[1366px] px-5 pt-9 lg:px-[60px]">
        <section aria-labelledby="wallet-heading">
            <p class="text-[11px] font-bold tracking-wider text-auth-brand uppercase">DOMPET SUARA</p>
            <h1 id="wallet-heading" class="mt-2 text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[40px]">
                Dukungan hebat dimulai di sini.
            </h1>
            <p class="mt-2.5 text-[15px] text-[#64748B]">
                Pantau saldo dan setiap langkah dukunganmu, dalam satu tempat.
            </p>
        </section>

        <section class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-[1.75fr_1fr_1fr]" aria-label="Statistik dompet suara">
            <article class="flex min-h-[192px] flex-col justify-between rounded-[22px] bg-auth-panel p-7 md:col-span-2 lg:col-span-1">
                <p class="text-[13px] font-bold text-auth-brand">Saldo suara aktif</p>

                <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="flex items-baseline gap-2.5">
                            <span class="text-[52px] leading-none font-extrabold tracking-tight text-[#0F172A]">{{ $active_balance }}</span>
                            <span class="text-[15px] font-medium text-[#64748B]">suara</span>
                        </p>
                        <p class="mt-4 text-xs text-[#64748B]">{{ $active_caption }}</p>
                    </div>

                    <a href="{{ route('packages.index') }}" class="mb-2 inline-flex h-[46px] min-w-[176px] items-center justify-center rounded-xl bg-auth-brand px-6 text-[13px] font-bold text-white transition hover:bg-[#5E41B5]">
                        Beli paket data
                    </a>
                </div>
            </article>

            <article class="flex min-h-[192px] flex-col justify-between rounded-[22px] bg-white p-7">
                <p class="inline-flex items-center gap-1.5 text-[13px] font-bold text-[#64748B]">
                    <svg viewBox="0 0 16 16" class="size-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11.5 4.5 4.5 11.5M10.5 11.5h-6v-6"/></svg>
                    Suara masuk
                </p>

                <p class="mt-3 text-[42px] leading-none font-extrabold tracking-tight text-[#0F172A]">{{ $incoming['value'] }}</p>

                <p class="mt-4 text-xs text-[#64748B]">{{ $incoming['caption'] }}</p>
            </article>

            <article class="flex min-h-[192px] flex-col justify-between rounded-[22px] bg-white p-7">
                <p class="inline-flex items-center gap-1.5 text-[13px] font-bold text-[#64748B]">
                    <svg viewBox="0 0 16 16" class="size-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6"/></svg>
                    Suara terpakai
                </p>

                <p class="mt-3 text-[42px] leading-none font-extrabold tracking-tight text-[#0F172A]">{{ $outgoing['value'] }}</p>

                <p class="mt-4 text-xs text-[#64748B]">{{ $outgoing['caption'] }}</p>
            </article>
        </section>

        <section class="mt-9" data-wallet-root aria-labelledby="wallet-trail-heading">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="wallet-trail-heading" class="text-[24px] font-extrabold text-[#0F172A]">Jejak dukunganmu</h2>

                <div class="flex flex-wrap gap-3 text-xs font-bold" role="group" aria-label="Filter aktivitas dompet">
                    @foreach ($filters as $key => $label)
                        <button
                            type="button"
                            data-wallet-filter="{{ $key }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            @class([
                                'h-[38px] min-w-[98px] cursor-pointer rounded-xl px-5 transition',
                                'bg-ink text-white' => $loop->first,
                                'bg-white text-[#64748B] hover:text-[#0F172A]' => ! $loop->first,
                            ])
                        >{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 rounded-[24px] bg-white px-7 py-2">
                @if (count($activities) === 0)
                    <p class="py-8 text-center text-xs text-[#64748B]">
                        Belum ada jejak dukungan atau transaksi. Mulai dengan membeli paket data atau memberikan suara di event berlangsung.
                    </p>
                @else
                    <ul>
                    @foreach ($activities as $activity)
                        @php
                            $isOutgoing = $activity['type'] === 'out';
                        @endphp
                        <li
                            @class([
                                'flex items-center justify-between gap-4 py-6',
                                'border-t border-[#EAE7DE]' => ! $loop->first,
                            ])
                            data-wallet-row
                            data-type="{{ $activity['type'] }}"
                        >
                            <div class="flex items-center gap-4">
                                <span @class([
                                    'grid size-[44px] shrink-0 place-items-center rounded-xl text-auth-brand',
                                    'bg-[#FFC9B2]' => $isOutgoing,
                                    'bg-auth-panel' => ! $isOutgoing,
                                ]) aria-hidden="true">
                                    @if ($isOutgoing)
                                        <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M9 7h8v8"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 7L7 17M15 17H7V9"/></svg>
                                    @endif
                                </span>

                                <div>
                                    <p class="text-[14px] font-extrabold text-[#0F172A]">{{ $activity['title'] }}</p>
                                    <p class="mt-1 text-xs text-[#64748B]">{{ $activity['subtitle'] }}</p>
                                </div>
                            </div>

                            <div class="shrink-0 text-right">
                                <p @class([
                                    'text-[14px] font-extrabold',
                                    'text-[#0F172A]' => $isOutgoing,
                                    'text-auth-brand' => ! $isOutgoing,
                                ])>{{ $activity['amount'] }}</p>
                                <p class="mt-1 text-[11px] text-[#64748B]">{{ $activity['status'] }}</p>
                            </div>
                        </li>
                    @endforeach
                    </ul>
                @endif

                <p class="hidden py-8 text-center text-xs text-[#64748B]" data-wallet-empty>
                    Belum ada aktivitas pada kategori ini.
                </p>
            </div>
        </section>
    </main>

    <x-dashboard.footer />
</body>
</html>
