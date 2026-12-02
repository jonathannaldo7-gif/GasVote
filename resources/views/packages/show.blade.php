@php
    $unitPrice = $package['price'];
    $unitBonus = $package['bonus'];
    $afterBalance = $user['balance'] + $unitBonus;
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout {{ $package['provider'] }} {{ $package['quota'] }} — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="packages" />

    <main class="mx-auto max-w-[1366px] px-5 pt-8 lg:px-[60px]">
        <div>
            <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-1.5 text-xs text-[#64748B] hover:text-auth-brand">
                <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Kembali ke paket data
            </a>

            <h1 class="mt-3 text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[38px]">
                Selangkah lagi untuk mendukung.
            </h1>

            <ol class="mt-5 flex flex-wrap items-center gap-4 text-xs font-semibold text-auth-brand" aria-label="Tahapan pembelian">
                <li>01 Pilih paket</li>
                <li class="hidden h-px w-12 bg-[#B7A6EA] sm:inline-block" aria-hidden="true"></li>
                <li>02 Pembayaran</li>
                <li class="hidden h-px w-12 bg-[#B7A6EA] sm:inline-block" aria-hidden="true"></li>
                <li>03 Kuota &amp; bonus masuk</li>
            </ol>
        </div>

        <form
            method="POST"
            action="{{ route('checkout.store') }}"
            class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_426px] lg:items-start"
            data-checkout-form
            data-unit-price="{{ $unitPrice }}"
            data-unit-bonus="{{ $unitBonus }}"
            data-initial-balance="{{ $user['balance'] }}"
            novalidate
        >
            @csrf
            <input type="hidden" name="package_slug" value="{{ $package['slug'] }}">
            <input type="hidden" name="quantity" value="1" data-qty-input>
            {{-- Kolom Kiri --}}
            <div class="grid gap-6">
                {{-- Kartu Pesanan --}}
                <section class="rounded-[22px] bg-white p-7" aria-labelledby="order-heading">
                    <h2 id="order-heading" class="text-[19px] font-extrabold text-[#0F172A]">Pesanan kamu</h2>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="flex size-[74px] shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-auth-panel">
                                <img src="{{ asset('images/icon-sim-package.png') }}" alt="Ikon paket data" class="h-full w-full object-cover" width="204" height="195">
                            </div>

                            <div>
                                <p class="text-[16px] font-extrabold text-[#0F172A]">Paket Data {{ $package['provider'] }} {{ $package['quota'] }}</p>
                                <p class="mt-1.5 text-xs text-[#64748B]">{{ $package['detail'] }} · +{{ $unitBonus }} suara</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3.5 text-[15px] font-extrabold text-[#0F172A]">
                            <button type="button" data-qty-minus aria-label="Kurangi jumlah paket" class="grid size-7 place-items-center rounded-lg hover:bg-auth-panel">−</button>
                            <span data-qty-value class="min-w-4 text-center">1</span>
                            <button type="button" data-qty-plus aria-label="Tambah jumlah paket" class="grid size-7 place-items-center rounded-lg hover:bg-auth-panel">+</button>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="checkout-phone" class="block text-[11px] font-medium text-[#64748B]">Nomor tujuan</label>
                        <div class="mt-2 flex h-[50px] items-center justify-between gap-3 rounded-xl bg-auth-bg px-4">
                            <input
                                id="checkout-phone"
                                type="tel"
                                name="phone"
                                value="{{ $phone }}"
                                readonly
                                data-checkout-phone
                                class="w-full bg-transparent text-[14.5px] font-extrabold tracking-wide text-[#0F172A] focus:outline-none"
                            >
                            <div class="flex shrink-0 items-center gap-4">
                                <x-telkomsel-logo />
                                <button type="button" data-edit-phone class="text-xs font-bold text-auth-brand hover:underline">Ubah</button>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Metode Pembayaran --}}
                <section class="rounded-[22px] bg-white p-7" aria-labelledby="payment-method-heading">
                    <h2 id="payment-method-heading" class="text-[19px] font-extrabold text-[#0F172A]">Metode pembayaran</h2>

                    <div class="mt-5 grid gap-3.5" role="radiogroup" aria-label="Metode pembayaran">
                        <label
                            data-payment-option="QRIS"
                            class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border-[1.5px] border-[#7E61D5] bg-auth-panel px-5 py-4 transition"
                        >
                            <input type="radio" name="payment_method" value="QRIS" checked class="sr-only">
                            <div class="flex items-center gap-4">
                                <svg data-payment-icon viewBox="0 0 24 24" class="size-5 shrink-0 text-auth-brand" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="16" rx="2"/>
                                    <rect x="9" y="9" width="6" height="6" fill="currentColor" stroke="none"/>
                                </svg>
                                <div>
                                    <p class="text-[14px] font-extrabold text-[#0F172A]">QRIS</p>
                                    <p class="mt-1 text-xs text-[#64748B]">Bayar dari aplikasi bank atau e-wallet favoritmu</p>
                                </div>
                            </div>

                            <span data-payment-radio class="grid size-[18px] shrink-0 place-items-center rounded-full border-[1.8px] border-auth-brand">
                                <span data-payment-dot class="size-2.5 rounded-full bg-auth-brand"></span>
                            </span>
                        </label>

                        <label
                            data-payment-option="Virtual account"
                            class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border-[1.5px] border-transparent bg-auth-bg px-5 py-4 transition hover:border-[#7E61D5]/40"
                        >
                            <input type="radio" name="payment_method" value="Virtual account" class="sr-only">
                            <div class="flex items-center gap-4">
                                <svg data-payment-icon viewBox="0 0 24 24" class="size-5 shrink-0 text-[#475569]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="4" width="16" height="16" rx="2"/>
                                    <path d="M4 8h16M4 12h16M4 16h16"/>
                                </svg>
                                <div>
                                    <p class="text-[14px] font-extrabold text-[#0F172A]">Virtual account</p>
                                    <p class="mt-1 text-xs text-[#64748B]">BCA, BNI, BRI, dan Mandiri</p>
                                </div>
                            </div>

                            <span data-payment-radio class="grid size-[18px] shrink-0 place-items-center rounded-full border-[1.8px] border-[#64748B]">
                                <span data-payment-dot class="hidden size-2.5 rounded-full bg-auth-brand"></span>
                            </span>
                        </label>

                        <div data-va-bank-panel class="hidden rounded-2xl border border-[#EFECE3] bg-auth-bg px-5 py-4">
                            <p class="text-xs font-bold text-[#0F172A]">Pilih bank Virtual Account</p>
                            <div class="mt-3 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                                @foreach (['BCA', 'BNI', 'BRI', 'Mandiri'] as $bank)
                                    <label class="flex cursor-pointer items-center justify-center rounded-xl border border-[#E6E2D8] bg-white px-3 py-2.5 text-xs font-extrabold text-[#0F172A] has-[:checked]:border-auth-brand has-[:checked]:bg-auth-panel has-[:checked]:text-auth-brand">
                                        <input type="radio" name="payment_bank" value="{{ $bank }}" @checked($loop->first) class="sr-only">
                                        {{ $bank }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Catatan Kiri Bawah --}}
                <div class="mt-1 space-y-3 text-xs text-[#64748B]">
                    <p>Email bukti transaksi: {{ $user['email'] }}</p>
                    <p>Kuota dikirim ke nomor tujuan dan bonus suara masuk setelah pembayaran lunas.</p>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="grid gap-6">
                {{-- Ringkasan Pembayaran --}}
                <section class="rounded-[22px] bg-white p-7" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="text-[19px] font-extrabold text-[#0F172A]">Ringkasan pembayaran</h2>

                    <div class="mt-6 space-y-3.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[#64748B]">{{ $package['provider'] }} {{ $package['quota'] }} × <span data-summary-qty>1</span></span>
                            <span class="font-extrabold text-[#0F172A]" data-summary-subtotal>Rp{{ number_format($unitPrice, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#64748B]">Biaya layanan</span>
                            <span class="font-extrabold text-[#0F172A]">Rp0</span>
                        </div>
                    </div>

                    <hr class="my-5 border-[#EAE7DE]">

                    <div class="flex items-center justify-between">
                        <span class="text-[14px] font-extrabold text-[#0F172A]">Total pembayaran</span>
                        <span class="text-[22px] leading-none font-extrabold text-[#0F172A]" data-summary-total>Rp{{ number_format($unitPrice, 0, ',', '.') }}</span>
                    </div>

                    <div class="mt-6 rounded-2xl bg-[#D7F281] px-5 py-4">
                        <p class="text-xs font-medium text-[#0F172A]">Kamu akan mendapat</p>
                        <p class="mt-1.5 text-[28px] leading-tight font-extrabold text-[#0F172A]" data-summary-bonus>+{{ $unitBonus }} suara</p>
                        <p class="mt-1.5 text-[11px] font-medium text-[#0F172A]">
                            Saldo setelah lunas: <span data-summary-after-balance>{{ number_format($afterBalance, 0, ',', '.') }}</span> suara
                        </p>
                    </div>

                    <button type="submit" class="mt-5 inline-flex h-[48px] w-full items-center justify-center gap-2 rounded-xl bg-auth-brand px-5 text-xs font-bold text-white shadow-[0_6px_16px_-4px_rgba(112,80,206,0.45)] transition hover:bg-auth-brand/90">
                        <span data-pay-button-label>Bayar Rp{{ number_format($unitPrice, 0, ',', '.') }}</span>
                        <x-icon-arrow class="size-2.5" />
                    </button>

                    <p class="mt-3 hidden rounded-xl bg-auth-panel px-3.5 py-2.5 text-xs font-semibold text-auth-brand" role="status" data-checkout-notice></p>

                    <p class="mt-4 text-[10.5px] leading-[16px] text-[#64748B]">
                        Dengan melanjutkan, kamu menyetujui<br>
                        <a href="{{ route('pages.show', 'syarat-ketentuan') }}" class="hover:text-auth-brand hover:underline">Syarat &amp; Ketentuan GasVote</a>.
                    </p>
                </section>

                {{-- Informasi Tambahan --}}
                <aside class="rounded-[22px] bg-auth-panel px-6 py-5">
                    <h3 class="text-[14.5px] font-extrabold text-[#0F172A]">Periksa nomor sebelum membayar.</h3>
                    <p class="mt-2.5 text-[11px] leading-[18px] text-[#64748B]">
                        Paket digital akan dikirim ke nomor tujuan.<br>
                        Contoh paket dan harga untuk kebutuhan desain.
                    </p>
                </aside>
            </div>
        </form>
    </main>

    <x-dashboard.footer />
</body>
</html>
