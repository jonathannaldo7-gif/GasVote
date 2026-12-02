<section class="mx-auto grid max-w-[1006px] items-start gap-8 px-5 pt-7 pb-14 md:grid-cols-[1fr_auto] md:px-11 md:pb-[56px]">
    <div>
        <p class="text-[10px] font-extrabold tracking-wide text-brand uppercase">Kuota jalan. Dukungan gas terus.</p>
        <h1 class="mt-1.5 text-[40px] leading-[1.15] font-extrabold md:text-[52px]">Isi kuotamu.<br>Gas jagoanmu!</h1>
        <p class="mt-5 max-w-sm text-[13px] leading-relaxed text-muted">
            Beli paket data Telkomsel, dapatkan bonus suara.<br class="hidden md:block">
            Internet tetap lancar, dukungan buat jagoan makin besar.
        </p>
        <div class="mt-7 flex flex-wrap gap-3 text-[11px] font-bold">
            <a href="{{ route('register') }}" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand px-5 text-white hover:bg-brand/90">
                Daftar &amp; mulai <x-icon-arrow />
            </a>
            <a href="#event-voting" class="inline-flex h-9 items-center rounded-lg border border-line bg-white px-5 hover:bg-lavender">Lihat event</a>
        </div>
        <div class="mt-7 flex items-center gap-3 text-[10px] font-semibold text-muted" aria-label="Slide 1 dari 3">
            <span>01 / 03</span>
            <span class="h-[3px] w-9 rounded-full bg-brand"></span>
            <span class="h-[3px] w-6 rounded-full bg-line"></span>
        </div>
    </div>

    <div class="relative mx-auto mt-2 w-full max-w-[337px] md:mr-[29px] md:mt-[29px]">
        <img src="{{ asset('images/hero-mascot.png') }}" alt="Maskot GasVote: kotak suara ungu bersama bintang oranye" class="block w-full" width="690" height="525">
        <span class="absolute top-[90.3%] left-[49%] w-[48%] rounded-lg bg-lime py-1.5 text-center text-[10px] font-extrabold whitespace-nowrap">Suara kecil, dampak besar!</span>
    </div>
</section>
