<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pembelian — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="history" />

    <main class="mx-auto max-w-[1366px] px-5 pt-9 lg:px-[60px]">
        <section aria-labelledby="history-heading">
            <h1 id="history-heading" class="text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[40px]">
                Semua pembelian, satu riwayat.
            </h1>
            <p class="mt-3 text-[15px] text-[#64748B]">
                Pantau status pembayaran, paket data, dan bonus suara yang kamu terima.
            </p>
        </section>

        <section class="mt-7 grid gap-6 md:grid-cols-3" aria-label="Statistik transaksi">
            @foreach ($stats as $stat)
                <article @class([
                    'flex min-h-[118px] flex-col justify-between rounded-[22px] p-6',
                    'bg-auth-panel' => $stat['highlighted'],
                    'bg-white' => ! $stat['highlighted'],
                ])>
                    <p class="text-[13px] font-medium text-[#64748B]">{{ $stat['label'] }}</p>
                    <p class="mt-2.5 text-[30px] leading-tight font-extrabold text-[#0F172A]">{{ $stat['value'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="mt-8 rounded-[24px] bg-white p-7" data-history-root aria-labelledby="transactions-heading">
            @if (session('history_status'))
                <p class="mb-5 rounded-xl bg-[#ECFDF5] px-4 py-3 text-xs font-bold text-[#15803D]" role="status">
                    {{ session('history_status') }}
                </p>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="transactions-heading" class="text-[21px] font-extrabold text-[#0F172A]">Riwayat transaksi</h2>

                <label class="flex h-[40px] w-full cursor-pointer items-center rounded-xl bg-auth-bg px-4 sm:w-[258px]">
                    <span class="sr-only">Filter status transaksi</span>
                    <select data-history-filter class="cursor-pointer appearance-none bg-transparent pr-5 text-xs font-extrabold text-[#0F172A] focus:outline-none">
                        <option value="semua" selected>Semua status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="lunas">Lunas</option>
                    </select>
                    <svg viewBox="0 0 16 16" class="pointer-events-none -ml-3.5 size-3 text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                </label>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left">
                    <thead>
                        <tr class="bg-auth-bg text-[10.5px] font-bold tracking-wider text-[#64748B] uppercase">
                            <th scope="col" class="rounded-l-xl px-4 py-3">No. Transaksi</th>
                            <th scope="col" class="px-4 py-3">Paket Data</th>
                            <th scope="col" class="px-4 py-3">Nomor Tujuan</th>
                            <th scope="col" class="px-4 py-3">Total</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="rounded-r-xl px-4 py-3">Bonus</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EAE7DE]">
                        @forelse ($transactions as $transaction)
                            <tr data-history-row data-status="{{ $transaction['status'] }}">
                                <td class="px-4 py-5 align-top">
                                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">{{ $transaction['invoice'] }}</p>
                                    <p class="mt-1.5 text-[11px] text-[#64748B]">{{ $transaction['datetime'] }}</p>
                                </td>

                                <td class="px-4 py-5 align-top">
                                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">{{ $transaction['package_name'] }}</p>
                                    <p class="mt-1.5 text-[11px] text-[#64748B]">{{ $transaction['package_detail'] }}</p>
                                </td>

                                <td class="px-4 py-5 align-middle text-[13px] font-medium text-[#0F172A]">
                                    {{ $transaction['phone'] }}
                                </td>

                                <td class="px-4 py-5 align-middle text-[14px] font-extrabold text-[#0F172A]">
                                    Rp{{ number_format($transaction['total'], 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-5 align-top">
                                    @if ($transaction['status'] === 'menunggu')
                                        <span class="inline-flex h-[32px] w-[148px] items-center rounded-lg bg-[#FEF9E1] px-3.5 text-xs font-bold text-[#B97316]">
                                            {{ $transaction['status_label'] }}
                                        </span>
                                        <div>
                                            <a href="{{ route('payments.show', $transaction['invoice']) }}" class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-auth-brand hover:underline">
                                                Lanjut bayar <span aria-hidden="true">→</span>
                                            </a>
                                        </div>
                                    @else
                                        <span class="inline-flex h-[32px] w-[148px] items-center rounded-lg bg-[#ECFDF5] px-3.5 text-xs font-bold text-[#15803D]">
                                            {{ $transaction['status_label'] }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-5 align-middle text-xs font-bold text-auth-brand">
                                    {{ $transaction['bonus_label'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-xs text-[#64748B]">
                                    Belum ada riwayat pembelian paket data untuk akun ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="mt-4 hidden rounded-xl bg-auth-bg p-6 text-center text-xs text-[#64748B]" data-history-empty>
                Tidak ada transaksi dengan status tersebut.
            </p>

            <p class="mt-5 text-[11px] text-[#64748B]">
                *Bonus untuk transaksi menunggu akan ditambahkan setelah pembayaran lunas.
            </p>
        </section>
    </main>

    <x-dashboard.footer />
</body>
</html>
