@props(['activities'])

<aside id="aktivitas-terbaru" class="flex h-full flex-col rounded-[24px] bg-white p-7">
    <h2 class="text-[21px] font-extrabold text-[#0F172A]">Aktivitas terbaru</h2>

    @if (count($activities) === 0)
        <div class="mt-6 rounded-2xl bg-auth-bg px-5 py-8 text-center">
            <p class="text-xs font-bold text-[#0F172A]">Belum ada aktivitas</p>
            <p class="mt-1.5 text-[11.5px] leading-relaxed text-[#64748B]">
                Riwayat pembelian paket data dan dukungan suaramu akan muncul di sini.
            </p>
        </div>
    @else
        <ul class="mt-6 grid gap-7">
        @foreach ($activities as $activity)
            @php
                $isOutgoing = $activity['type'] === 'out';
            @endphp
            <li class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <span @class([
                        'grid size-[44px] shrink-0 place-items-center rounded-xl text-auth-brand',
                        'bg-[#FDD8C5]' => $isOutgoing,
                        'bg-auth-panel' => ! $isOutgoing,
                    ]) aria-hidden="true">
                        @if ($isOutgoing)
                            <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M9 7h8v8"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 7L7 17M15 17H7V9"/></svg>
                        @endif
                    </span>

                    <div>
                        <p class="text-[13.5px] font-bold text-[#0F172A]">{{ $activity['title'] }}</p>
                        <p class="mt-1 text-[11.5px] text-[#64748B]">{{ $activity['subtitle'] }}</p>
                    </div>
                </div>

                <div class="shrink-0 text-right">
                    <p @class([
                        'text-[13px] font-bold',
                        'text-[#0F172A]' => $isOutgoing,
                        'text-auth-brand' => ! $isOutgoing,
                    ])>{{ $activity['amount'] }}</p>
                    <p class="mt-1 text-[10.5px] text-[#64748B]">{{ $activity['time'] }}</p>
                </div>
            </li>
        @endforeach
    </ul>
    @endif

    <div class="mt-auto pt-8">
        <a href="{{ route('history.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-auth-brand hover:underline">
            Lihat semua riwayat <span aria-hidden="true">→</span>
        </a>
    </div>
</aside>
