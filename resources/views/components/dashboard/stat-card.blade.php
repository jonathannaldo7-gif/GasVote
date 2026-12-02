@props(['stat'])

<article @if ($stat['highlighted']) id="saldo-suara" @endif @class([
    'flex min-h-[152px] flex-col justify-between rounded-[22px] p-6',
    'bg-auth-panel' => $stat['highlighted'],
    'bg-white' => ! $stat['highlighted'],
])>
    <p class="text-[13px] font-semibold text-[#64748B]">{{ $stat['label'] }}</p>

    <p class="mt-2 text-[42px] leading-none font-extrabold text-[#0F172A]">{{ $stat['value'] }}</p>

    <div class="mt-4 flex items-center justify-between gap-2">
        <span class="text-xs text-[#64748B]">{{ $stat['caption'] }}</span>

        @if ($stat['link_label'])
            <a href="{{ $stat['link_href'] }}" class="inline-flex items-center gap-1 text-xs font-bold text-auth-brand hover:underline">
                {{ $stat['link_label'] }}
                <x-icon-arrow class="size-2.5" />
            </a>
        @endif
    </div>
</article>
