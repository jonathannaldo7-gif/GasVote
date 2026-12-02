<header class="border-b border-line">
    <nav class="mx-auto flex h-[66px] max-w-[1006px] items-center justify-between px-5 md:px-11" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" aria-label="GasVote — beranda" class="shrink-0">
            <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-9 w-auto">
        </a>

        <ul class="hidden items-center gap-12 text-[11px] font-semibold md:flex">
            <li><a href="{{ route('home') }}#paket-data" class="hover:text-brand">Paket data</a></li>
            <li><a href="{{ route('home') }}#event-voting" class="hover:text-brand">Event voting</a></li>
            <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-brand">Cara kerja</a></li>
        </ul>

        <div class="flex items-center gap-3 text-[11px] font-bold">
            <a href="{{ route('login') }}" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand px-4 text-white hover:bg-brand/90">
                Masuk user <x-icon-arrow />
            </a>
            <a href="{{ route('admin.login') }}" class="hidden h-9 items-center rounded-lg border border-line bg-white px-4 hover:bg-lavender sm:inline-flex">Masuk admin</a>
            <button type="button" class="grid size-9 place-items-center rounded-lg border border-line bg-white md:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
            </button>
        </div>
    </nav>

    <div id="mobile-menu" class="hidden border-t border-line bg-cream px-5 py-4 md:hidden" data-nav-menu>
        <ul class="grid gap-3 text-sm font-semibold">
            <li><a href="{{ route('home') }}#paket-data">Paket data</a></li>
            <li><a href="{{ route('home') }}#event-voting">Event voting</a></li>
            <li><a href="{{ route('home') }}#cara-kerja">Cara kerja</a></li>
            <li><a href="{{ route('admin.login') }}">Masuk admin</a></li>
        </ul>
    </div>
</header>
