@props(['package'])

<article
    data-buy-package-card
    data-price="{{ $package['price'] }}"
    data-gb="{{ $package['gb'] }}"
    data-recommended="{{ $package['recommended_order'] }}"
    data-selected="{{ $package['selected'] ? 'true' : 'false' }}"
    @class([
        'flex cursor-pointer flex-col rounded-[22px] border-[1.5px] p-6 transition',
        'border-[#7E61D5] bg-auth-panel' => $package['selected'],
        'border-transparent bg-white hover:border-[#7E61D5]/40' => ! $package['selected'],
    ])
>
    <x-telkomsel-logo />

    <p class="mt-4 text-[34px] leading-none font-extrabold text-[#0F172A] xl:text-[36px]">{{ $package['quota'] }}</p>
    <p class="mt-3 text-xs text-[#64748B]">{{ $package['detail'] }}</p>

    <div class="mt-4">
        <span class="inline-flex h-[32px] w-[156px] items-center gap-1.5 rounded-[10px] bg-[#D7F579] px-3 text-[11px] font-extrabold text-[#0F172A]">
            <svg viewBox="0 0 24 24" class="size-2.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
            +{{ $package['bonus'] }} suara
        </span>
    </div>

    <p class="mt-4 text-[21px] leading-tight font-extrabold text-[#0F172A]">Rp{{ number_format($package['price'], 0, ',', '.') }}</p>

    <a href="{{ route('packages.show', $package['slug']) }}" data-buy-package-cta class="mt-5 inline-flex h-[42px] w-full items-center justify-center gap-1.5 rounded-xl bg-auth-brand px-4 text-xs font-bold text-white shadow-[0_6px_16px_-4px_rgba(112,80,206,0.4)] transition hover:bg-auth-brand/90">
        Pilih paket
        <x-icon-arrow class="size-2.5" />
    </a>
</article>
