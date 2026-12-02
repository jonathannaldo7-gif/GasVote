@php
    $maxChartValue = max(1, collect($chart['bars'])->max('value'));
@endphp

<x-admin.layout :admin="$admin" active="overview" breadcrumb="Dashboard admin" title="Dashboard Admin — GasVote">
    <section aria-labelledby="admin-heading">
        <h1 id="admin-heading" class="text-[28px] leading-[1.2] font-extrabold tracking-tight text-[#0F172A] lg:text-[34px]">
            Halo, {{ $admin['first_name'] }}. Semua dalam kendali.
        </h1>
        <p class="mt-2 text-[13.5px] text-[#64748B]">
            Ringkasan aktivitas GasVote · {{ $date_label }}
        </p>
    </section>

    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik admin">
        @foreach ($stats as $stat)
            <article @class([
                'flex min-h-[144px] flex-col justify-between rounded-[20px] p-6',
                'bg-auth-panel' => $stat['highlighted'],
                'bg-white' => ! $stat['highlighted'],
            ])>
                <p class="text-xs font-semibold text-[#64748B]">{{ $stat['label'] }}</p>
                <p class="mt-2 text-[32px] leading-none font-extrabold tracking-tight text-[#0F172A]">{{ $stat['value'] }}</p>
                <p class="mt-3 text-[11px] text-[#64748B]">{{ $stat['caption'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1.85fr)_minmax(0,1fr)]" aria-label="Grafik transaksi dan event berlangsung">
        <article class="flex flex-col justify-between rounded-[22px] bg-white p-7">
            <div>
                <h2 class="text-[19px] font-extrabold text-[#0F172A]">{{ $chart['title'] }}</h2>
                <p class="mt-1 text-xs text-[#64748B]">{{ $chart['subtitle'] }}</p>
            </div>

            <div class="mt-8 grid grid-cols-4 items-end gap-4 px-1 sm:gap-8 sm:px-5">
                @foreach ($chart['bars'] as $bar)
                    @php
                        $barHeight = $bar['value'] > 0
                            ? max(18, (int) round(($bar['value'] / $maxChartValue) * 124))
                            : 10;
                    @endphp
                    <div class="flex flex-col items-center">
                        <span class="mb-2 text-xs font-bold text-auth-brand">{{ $bar['value'] }}</span>
                        <div
                            @class([
                                'w-full max-w-[82px] rounded-[12px] transition-all',
                                'bg-auth-brand' => $bar['highlighted'] && $bar['value'] > 0,
                                'bg-auth-panel' => ! ($bar['highlighted'] && $bar['value'] > 0),
                            ])
                            style="height: {{ $barHeight }}px;"
                            aria-label="{{ $bar['label'] }}: {{ $bar['value'] }} transaksi"
                        ></div>
                        <span class="mt-3 text-center text-[10.5px] font-medium text-[#64748B]">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <aside id="event-berlangsung" class="flex flex-col justify-between rounded-[22px] bg-auth-panel p-7">
            <div>
                <h2 class="text-[19px] font-extrabold text-[#0F172A]">Event sedang ngegas</h2>

                <ul class="mt-5 grid gap-5">
                    @foreach ($ongoing_events as $event)
                        <li>
                            <p class="text-[14px] font-extrabold text-[#0F172A]">{{ $event['title'] }}</p>
                            <p class="mt-1 text-xs text-[#64748B]">{{ $event['meta'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-7">
                <a href="{{ route('admin.events') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-auth-brand hover:underline">
                    Kelola semua event <span aria-hidden="true">→</span>
                </a>
            </div>
        </aside>
    </section>

    <section id="pembelian-terbaru" class="mt-6 rounded-[22px] bg-white p-7" aria-labelledby="recent-purchases-heading">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="recent-purchases-heading" class="text-[19px] font-extrabold text-[#0F172A]">Pembelian paket terbaru</h2>

                <a href="{{ route('admin.audit') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-auth-brand hover:underline">
                    Audit voting <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead>
                        <tr class="bg-auth-bg text-[10.5px] font-bold tracking-wider text-[#64748B] uppercase">
                            <th scope="col" class="rounded-l-xl px-4 py-3">Pembeli</th>
                            <th scope="col" class="px-4 py-3">Paket / Nomor tujuan</th>
                            <th scope="col" class="px-4 py-3">Pembayaran</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="rounded-r-xl px-4 py-3">Bonus suara</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EAE7DE]">
                        @forelse ($recent_purchases as $purchase)
                            <tr>
                                <td class="px-4 py-4.5 align-middle">
                                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">{{ $purchase['buyer_name'] }}</p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $purchase['buyer_email'] }}</p>
                                </td>

                                <td class="px-4 py-4.5 align-middle">
                                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">{{ $purchase['package'] }}</p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $purchase['phone'] }}</p>
                                </td>

                                <td class="px-4 py-4.5 align-middle">
                                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">Rp{{ number_format($purchase['amount'], 0, ',', '.') }}</p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $purchase['time'] }}</p>
                                </td>

                                <td class="px-4 py-4.5 align-middle">
                                    @if ($purchase['status'] === 'menunggu')
                                        <span class="inline-flex h-[30px] w-[136px] items-center rounded-lg bg-[#FEF9E1] px-3.5 text-xs font-bold text-[#B97316]">
                                            {{ $purchase['status_label'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex h-[30px] w-[136px] items-center rounded-lg bg-[#ECFDF5] px-3.5 text-xs font-bold text-[#15803D]">
                                            {{ $purchase['status_label'] }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-4.5 align-middle text-xs font-bold text-auth-brand">
                                    {{ $purchase['bonus_label'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-xs text-[#64748B]">
                                    Belum ada transaksi pembelian paket data dari pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    </section>
</x-admin.layout>
