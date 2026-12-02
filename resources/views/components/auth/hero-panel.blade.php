<aside class="relative hidden overflow-hidden rounded-[24px] bg-auth-panel lg:sticky lg:top-6 lg:block lg:h-[calc(100vh-48px)] lg:min-h-[760px] lg:w-[46%] lg:shrink-0 xl:w-[660px]">
    <a href="{{ route('home') }}" class="absolute top-[35px] left-[41px]" aria-label="GasVote — beranda">
        <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-auto w-[169px]">
    </a>

    <div class="absolute top-[161px] left-[41px] pr-8">
        <h2 class="text-[48px] leading-[1.15] font-extrabold tracking-tight text-[#0F172A] xl:text-[56px]">Jadi bagian dari<br>cerita hebat.</h2>
        <p class="mt-7 text-[17px] leading-[26px] text-[#64748B]">
            Isi paket data Telkomsel, kumpulkan bonus suara,<br>
            dan dukung jagoan pilihanmu.
        </p>
    </div>

    <img src="{{ asset('images/login-mascot.png') }}" alt="Maskot GasVote: kotak suara ungu bersama bintang oranye" class="absolute bottom-[104px] left-[152px] w-[394px] max-w-[70%]" width="840" height="672">

    <p class="absolute bottom-[46px] left-[41px] flex items-center gap-2.5 text-[17px] font-semibold text-auth-brand">
        <svg viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
        Setiap suara punya cerita.
    </p>
</aside>
