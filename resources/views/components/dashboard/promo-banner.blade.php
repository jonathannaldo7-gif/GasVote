<article class="flex min-h-[206px] flex-col justify-between gap-6 rounded-[24px] bg-auth-panel px-7 py-6 sm:flex-row sm:items-center">
    <div>
        <h2 class="text-[26px] leading-[1.2] font-extrabold text-[#0F172A] lg:text-[28px]">
            Kuotamu habis?<br>
            Dukungan jangan.
        </h2>
        <p class="mt-2.5 text-[13px] text-[#64748B]">Paket data Telkomsel + bonus suara di GasVote.</p>

        <a href="{{ route('packages.index') }}" class="mt-5 inline-flex h-[44px] w-[196px] items-center justify-center gap-2 rounded-xl bg-auth-brand px-6 text-xs font-bold text-white shadow-[0_6px_16px_-4px_rgba(112,80,206,0.4)] transition hover:bg-auth-brand/90">
            Beli paket data
            <x-icon-arrow class="size-2.5" />
        </a>
    </div>

    <img src="{{ asset('images/login-mascot.png') }}" alt="Maskot GasVote: kotak suara ungu bersama bintang oranye" class="mx-auto w-[195px] shrink-0 sm:mx-0 sm:mr-2" width="840" height="672">
</article>
