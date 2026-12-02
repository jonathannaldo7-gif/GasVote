@props(['heading', 'subtitle'])

<div>
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-[#64748B] hover:text-auth-brand">
        <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        Kembali ke beranda
    </a>

    <h1 data-auth-heading class="mt-8 text-[32px] leading-[44px] font-extrabold text-[#0F172A] lg:mt-[38px] lg:text-[38px]">{{ $heading }}</h1>
    <p data-auth-subtitle class="mt-3 text-sm leading-5 text-[#64748B]">{{ $subtitle }}</p>
</div>
