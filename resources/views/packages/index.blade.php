<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paket Data Telkomsel — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="packages" />

    <main class="mx-auto max-w-[1366px] px-5 pt-9 lg:px-[60px]">
        <section aria-labelledby="packages-heading">
            <p class="text-[11px] font-bold tracking-wider text-auth-brand uppercase">PAKET DATA TELKOMSEL</p>
            <h1 id="packages-heading" class="mt-2 text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[38px]">
                Kuota nambah, dukungan ngegas.
            </h1>
            <p class="mt-2.5 text-[14.5px] text-[#64748B]">
                Pilih paket untuk kebutuhanmu. Bonus suara otomatis masuk setelah pembayaran lunas.
            </p>
        </section>

        <section class="mt-7 rounded-[22px] bg-white px-7 py-6" aria-label="Nomor tujuan">
            <div class="grid gap-5 lg:grid-cols-[52%_1fr] lg:items-center">
                <div>
                    <label for="target-phone" class="block text-xs font-bold text-[#0F172A]">Nomor tujuan</label>
                    <div class="mt-2.5 flex h-[50px] items-center justify-between gap-3 rounded-xl bg-auth-bg px-4">
                        <input
                            id="target-phone"
                            type="tel"
                            name="phone"
                            value="{{ $defaultPhone }}"
                            inputmode="tel"
                            data-target-phone
                            class="w-full bg-transparent text-[15px] font-extrabold tracking-wide text-[#0F172A] focus:outline-none"
                        >
                        <x-telkomsel-logo class="shrink-0" />
                    </div>
                </div>

                <div class="lg:pl-3 lg:pt-4">
                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">Pastikan nomor sudah benar.</p>
                    <p class="mt-1.5 text-xs text-[#64748B]">Paket data akan dikirim ke nomor ini setelah pembayaran lunas.</p>
                </div>
            </div>
        </section>

        <section class="mt-9" aria-labelledby="choose-quota-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="choose-quota-heading" class="text-[24px] font-extrabold text-[#0F172A]">Pilih kuotamu</h2>

                <div class="relative inline-flex items-center text-xs text-[#64748B]">
                    <label for="package-sort" class="mr-1">Urutkan:</label>
                    <select id="package-sort" data-package-sort class="cursor-pointer appearance-none bg-transparent pr-4 font-medium text-[#64748B] focus:outline-none">
                        <option value="recommended" selected>Rekomendasi</option>
                        <option value="price-asc">Harga terendah</option>
                        <option value="price-desc">Harga tertinggi</option>
                        <option value="gb-desc">Kuota terbesar</option>
                    </select>
                    <svg viewBox="0 0 16 16" class="pointer-events-none absolute right-0 size-3 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                </div>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-buy-package-grid>
                @foreach ($packages as $package)
                    <x-packages.buy-card :package="$package" />
                @endforeach
            </div>

            <p class="mt-4 text-[11px] text-[#64748B]">
                Contoh paket, harga, masa aktif, dan bonus suara untuk kebutuhan desain; bukan penawaran resmi operator.
            </p>
        </section>

        <section class="mt-7 rounded-[24px] bg-auth-panel px-8 py-7" aria-labelledby="buy-steps-heading">
            <h2 id="buy-steps-heading" class="text-[22px] font-extrabold text-[#0F172A]">Kuota dan dukungan, sekali jalan.</h2>

            <ol class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ($steps as $step)
                    <li class="text-[13px] font-bold text-[#0F172A]">
                        <span class="mr-2 font-extrabold">{{ $step['number'] }}</span>{{ $step['label'] }}
                    </li>
                @endforeach
            </ol>
        </section>
    </main>

    <x-dashboard.footer />
</body>
</html>
