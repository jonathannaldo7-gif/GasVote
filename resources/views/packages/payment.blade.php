<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran {{ $purchase->invoice_number }} — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="packages" />

    <main class="mx-auto max-w-[1366px] px-5 pt-8 lg:px-[60px]">
        <a href="{{ route('history.index') }}" class="inline-flex items-center gap-1.5 text-xs text-[#64748B] hover:text-auth-brand">
            <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            Kembali ke riwayat pembelian
        </a>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold tracking-wider text-auth-brand uppercase">PEMBAYARAN DEMO · {{ $purchase->invoice_number }}</p>
                <h1 class="mt-1.5 text-[30px] leading-tight font-extrabold tracking-tight text-[#0F172A] lg:text-[36px]">
                    Selesaikan pembayaranmu.
                </h1>
            </div>

            @if ($purchase->status === 'lunas')
                <span class="inline-flex h-[34px] items-center rounded-xl bg-[#ECFDF5] px-4 text-xs font-extrabold text-[#15803D]">
                    Lunas
                </span>
            @else
                <span class="inline-flex h-[34px] items-center gap-2 rounded-xl bg-[#FEF9E1] px-4 text-xs font-extrabold text-[#B97316]">
                    Menunggu pembayaran
                    @if ($purchase->expires_at)
                        · <span data-live-countdown data-ends-at="{{ $purchase->expires_at->toIso8601String() }}">30m : 00d</span>
                    @endif
                </span>
            @endif
        </div>

        <div class="mt-7 grid gap-7 lg:grid-cols-[minmax(0,1fr)_400px] lg:items-start">
            <section class="rounded-[24px] bg-white p-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-[19px] font-extrabold text-[#0F172A]">
                        {{ $purchase->payment_method === 'QRIS' ? 'Scan QRIS GasVote' : 'Transfer Virtual Account '.($purchase->payment_bank ?? 'BCA') }}
                    </h2>
                    <span class="rounded-lg bg-auth-panel px-3 py-1 text-xs font-bold text-auth-brand">{{ $purchase->payment_method }}</span>
                </div>

                @if ($purchase->payment_method === 'QRIS')
                    <div class="mt-6 flex flex-col items-center rounded-2xl bg-auth-bg p-7 text-center">
                        <div class="grid size-[196px] place-items-center rounded-2xl border border-[#EAE7DE] bg-white p-4 shadow-xs">
                            <svg viewBox="0 0 120 120" class="size-full text-[#0F172A]" fill="currentColor" aria-label="Kode QRIS Demo">
                                <rect x="6" y="6" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                                <rect x="15" y="15" width="14" height="14" rx="2"/>
                                <rect x="82" y="6" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                                <rect x="91" y="15" width="14" height="14" rx="2"/>
                                <rect x="6" y="82" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                                <rect x="15" y="91" width="14" height="14" rx="2"/>
                                <rect x="48" y="10" width="8" height="8"/><rect x="62" y="10" width="8" height="8"/>
                                <rect x="48" y="24" width="16" height="8"/><rect x="48" y="48" width="24" height="24" rx="4" fill="#7050CE"/>
                                <rect x="10" y="48" width="12" height="8"/><rect x="28" y="54" width="12" height="12"/>
                                <rect x="82" y="48" width="10" height="18"/><rect x="98" y="52" width="14" height="10"/>
                                <rect x="48" y="82" width="12" height="10"/><rect x="66" y="82" width="14" height="14"/>
                                <rect x="88" y="82" width="24" height="10"/><rect x="48" y="100" width="20" height="12"/>
                                <rect x="76" y="100" width="14" height="12"/><rect x="96" y="98" width="16" height="14"/>
                            </svg>
                        </div>

                        <p class="mt-4 text-xs font-bold text-[#0F172A]">GasVote Telkomsel Digital (Demo QRIS)</p>
                        <p class="mt-1 text-[11px] text-[#64748B]">Kode Referensi: {{ $purchase->payment_code }}</p>
                    </div>
                @else
                    <div class="mt-6 rounded-2xl bg-auth-bg p-6">
                        <p class="text-xs font-semibold text-[#64748B]">Nomor Virtual Account {{ $purchase->payment_bank ?? 'BCA' }}</p>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[24px] font-extrabold tracking-wider text-[#0F172A]" data-copy-target>{{ $purchase->payment_code }}</p>
                            <button type="button" data-copy-button class="h-[36px] cursor-pointer rounded-xl bg-auth-panel px-4 text-xs font-bold text-auth-brand hover:bg-[#DED0FA]">
                                Salin nomor VA
                            </button>
                        </div>
                        <p class="mt-3 text-xs text-[#64748B]">
                            Buka aplikasi mobile banking {{ $purchase->payment_bank ?? 'BCA' }}, pilih transfer Virtual Account, lalu masukkan nomor di atas sesuai nominal tepat.
                        </p>
                    </div>
                @endif

                <div class="mt-6 rounded-2xl bg-[#D7F281] px-5 py-4">
                    <p class="text-xs font-bold text-[#0F172A]">Mode Simulasi Pembayaran (Demo)</p>
                    <p class="mt-1 text-xs text-[#1E293B]">
                        Klik tombol konfirmasi di samping untuk menyimulasikan pembayaran berhasil. Status transaksi akan langsung berubah menjadi <strong>Lunas</strong> dan <strong>+{{ $purchase->bonus_votes }} suara</strong> otomatis masuk ke dompetmu.
                    </p>
                </div>
            </section>

            <aside class="rounded-[24px] bg-white p-7">
                <h2 class="text-[19px] font-extrabold text-[#0F172A]">Ringkasan pesanan</h2>

                <dl class="mt-5 grid gap-3.5 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#64748B]">Paket data</dt>
                        <dd class="font-extrabold text-[#0F172A]">{{ $purchase->dataPackage?->provider }} {{ $purchase->dataPackage?->quota }} × {{ $purchase->quantity }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#64748B]">Nomor tujuan</dt>
                        <dd class="font-bold text-[#0F172A]">{{ $purchase->phone }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#64748B]">Bonus suara</dt>
                        <dd class="font-extrabold text-auth-brand">+{{ $purchase->bonus_votes }} suara</dd>
                    </div>
                </dl>

                <hr class="my-5 border-[#EAE7DE]">

                <div class="flex items-center justify-between">
                    <span class="text-sm font-extrabold text-[#0F172A]">Total bayar</span>
                    <span class="text-[22px] font-extrabold text-[#0F172A]">Rp{{ number_format($purchase->total_amount, 0, ',', '.') }}</span>
                </div>

                @if ($purchase->status === 'menunggu')
                    <form method="POST" action="{{ route('payments.confirm', $purchase->invoice_number) }}" class="mt-6">
                        @csrf
                        <button type="submit" class="inline-flex h-[48px] w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-auth-brand px-5 text-xs font-bold text-white shadow-[0_6px_16px_-4px_rgba(112,80,206,0.45)] transition hover:bg-[#5E41B5]">
                            Konfirmasi Pembayaran (Demo)
                            <x-icon-arrow class="size-2.5" />
                        </button>
                    </form>
                @else
                    <a href="{{ route('events.index') }}" class="mt-6 inline-flex h-[48px] w-full items-center justify-center gap-2 rounded-xl bg-auth-brand px-5 text-xs font-bold text-white transition hover:bg-[#5E41B5]">
                        Gunakan suara untuk voting
                        <x-icon-arrow class="size-2.5" />
                    </a>
                @endif
            </aside>
        </div>
    </main>

    <x-dashboard.footer />
</body>
</html>
