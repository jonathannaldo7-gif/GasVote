@props(['package'])

<a href="{{ route('packages.show', $package['slug']) }}" @class([
    'group flex flex-col rounded-2xl p-4 transition hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-brand md:h-[145px]',
    'bg-lavender' => $package['highlighted'],
    'bg-white' => ! $package['highlighted'],
]) aria-label="Pilih paket {{ $package['quota'] }} {{ $package['provider'] }}">
    <p class="text-[11px] font-bold text-brand">{{ $package['provider'] }}</p>
    <p class="mt-2.5 text-[30px] leading-none font-extrabold">{{ $package['quota'] }}</p>
    <p class="mt-2 text-[9.5px] text-muted">{{ $package['detail'] }}</p>
    <div class="mt-auto flex items-center justify-between">
        <span class="text-[18px] font-extrabold">Rp{{ number_format($package['price'], 0, ',', '.') }}</span>
        <span class="rounded-lg bg-lime px-3.5 py-1.5 text-[10px] font-bold">+{{ $package['bonus'] }} suara</span>
    </div>
</a>
