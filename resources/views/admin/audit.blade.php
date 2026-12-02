<x-admin.layout :admin="$admin" active="audit" breadcrumb="Audit voting" title="Audit Voting — GasVote">
    <div data-admin-audit-root>
        <section aria-labelledby="admin-audit-heading">
            <h1 id="admin-audit-heading" class="text-[28px] leading-[1.2] font-extrabold tracking-tight text-[#0F172A] lg:text-[34px]">
                Setiap suara, tercatat jelas.
            </h1>
            <p class="mt-2 text-[13.5px] text-[#64748B]">
                Monitor dukungan masuk dan telusuri aktivitas pemilih secara transparan.
            </p>
        </section>

        <section class="mt-6 grid gap-5 md:grid-cols-3" aria-label="Statistik audit voting">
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

        <section class="mt-6 rounded-[22px] bg-white p-7" aria-labelledby="audit-history-heading">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="audit-history-heading" class="text-[19px] font-extrabold text-[#0F172A]">Riwayat voting</h2>

                <button
                    type="button"
                    data-audit-export
                    class="inline-flex h-[42px] min-w-[154px] cursor-pointer items-center justify-center gap-2 rounded-xl bg-auth-brand px-5 text-[13px] font-bold text-white transition hover:bg-[#5E41B5]"
                >
                    <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3v9M4.5 8.5 8 12l3.5-3.5"/></svg>
                    Ekspor CSV
                </button>
            </div>

            <div class="mt-5 grid gap-3.5 md:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)_minmax(0,0.85fr)]">
                <label class="relative flex h-[42px] items-center rounded-xl bg-auth-bg px-4">
                    <span class="sr-only">Cari nama atau email pemilih</span>
                    <svg viewBox="0 0 16 16" class="mr-2.5 size-3.5 shrink-0 text-[#94A3B8]" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="7" cy="7" r="4.5"/><path d="M10.5 10.5L14 14"/></svg>
                    <input
                        type="search"
                        data-audit-search
                        placeholder="Cari nama atau email pemilih..."
                        class="w-full bg-transparent text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none"
                    >
                </label>

                <label class="flex h-[42px] cursor-pointer items-center rounded-xl bg-auth-bg px-4">
                    <span class="sr-only">Filter event</span>
                    <select data-audit-event class="cursor-pointer appearance-none bg-transparent pr-5 text-xs font-extrabold text-[#0F172A] focus:outline-none">
                        @foreach ($event_options as $option)
                            <option value="{{ $option }}" @selected($loop->first)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <svg viewBox="0 0 16 16" class="pointer-events-none -ml-3.5 size-3 text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                </label>

                <label class="flex h-[42px] cursor-pointer items-center rounded-xl bg-auth-bg px-4">
                    <span class="sr-only">Filter kandidat</span>
                    <select data-audit-candidate class="cursor-pointer appearance-none bg-transparent pr-5 text-xs font-extrabold text-[#0F172A] focus:outline-none">
                        @foreach ($candidate_options as $option)
                            <option value="{{ $option }}" @selected($loop->first)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <svg viewBox="0 0 16 16" class="pointer-events-none -ml-3.5 size-3 text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                </label>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead>
                        <tr class="bg-auth-bg text-[10.5px] font-bold tracking-wider text-[#64748B] uppercase">
                            <th scope="col" class="rounded-l-xl px-4 py-3">Pemilih</th>
                            <th scope="col" class="px-4 py-3">Waktu</th>
                            <th scope="col" class="px-4 py-3">Event</th>
                            <th scope="col" class="px-4 py-3">Kandidat</th>
                            <th scope="col" class="rounded-r-xl px-4 py-3">Suara</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EAE7DE]">
                        @forelse ($records as $record)
                            <tr
                                data-audit-row
                                data-voter="{{ $record['voter_name'] }}"
                                data-email="{{ $record['voter_email'] }}"
                                data-time="{{ $record['date'] }} {{ $record['time'] }}"
                                data-event="{{ $record['event_full'] }}"
                                data-candidate="{{ $record['candidate'] }}"
                                data-votes="{{ $record['votes'] }}"
                            >
                                <td class="px-4 py-4 align-middle">
                                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">{{ $record['voter_name'] }}</p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $record['voter_email'] }}</p>
                                </td>

                                <td class="px-4 py-4 align-middle">
                                    <p class="text-[12.5px] font-medium text-[#0F172A]">{{ $record['date'] }}</p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $record['time'] }}</p>
                                </td>

                                <td class="px-4 py-4 align-middle">
                                    <p class="text-[12.5px] font-medium text-[#0F172A]">{{ $record['event_title'] }}</p>
                                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $record['event_year'] }}</p>
                                </td>

                                <td class="px-4 py-4 align-middle text-[13px] font-bold text-[#0F172A]">
                                    {{ $record['candidate'] }}
                                </td>

                                <td class="px-4 py-4 align-middle text-[17px] font-extrabold text-auth-brand">
                                    {{ $record['votes'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-xs text-[#64748B]">
                                    Belum ada riwayat voting yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="mt-4 hidden rounded-xl bg-auth-bg p-6 text-center text-xs text-[#64748B]" data-audit-empty>
                Tidak ada catatan voting yang cocok dengan pencarian atau filter.
            </p>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-4 text-[11px] text-[#64748B]">
                <p data-audit-summary>Menampilkan {{ count($records) }} dari {{ number_format($total_records ?? count($records), 0, ',', '.') }} transaksi</p>

                <nav class="flex items-center gap-3 text-xs" aria-label="Navigasi halaman riwayat voting">
                    <button type="button" data-audit-page="prev" class="cursor-pointer px-1 text-[#94A3B8] hover:text-[#0F172A]" aria-label="Halaman sebelumnya">‹</button>
                    <button type="button" data-audit-page="1" aria-current="page" class="cursor-pointer px-1 font-extrabold text-[#0F172A]">1</button>
                    <button type="button" data-audit-page="2" class="cursor-pointer px-1 font-medium text-[#64748B] hover:text-[#0F172A]">2</button>
                    <button type="button" data-audit-page="3" class="cursor-pointer px-1 font-medium text-[#64748B] hover:text-[#0F172A]">3</button>
                    <span class="px-1 text-[#94A3B8]" aria-hidden="true">...</span>
                    <button type="button" data-audit-page="193" class="cursor-pointer px-1 font-medium text-[#64748B] hover:text-[#0F172A]">193</button>
                    <button type="button" data-audit-page="next" class="cursor-pointer px-1 text-[#64748B] hover:text-[#0F172A]" aria-label="Halaman berikutnya">›</button>
                </nav>
            </div>
        </section>

        <aside class="mt-6 rounded-2xl bg-auth-panel px-6 py-5" aria-label="Informasi jejak audit">
            <p class="inline-flex items-center gap-2 text-[13px] font-bold text-auth-brand">
                <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8.5 3.2 3.2L13 4.8"/></svg>
                Data dukungan tersimpan sebagai jejak audit.
            </p>
            <p class="mt-1.5 text-xs text-[#64748B]">
                Gunakan pencarian, filter kandidat, atau unduh laporan untuk penelusuran lebih lanjut.
            </p>
        </aside>
    </div>
</x-admin.layout>
