<footer class="mt-6 border-t border-line">
    <div class="mx-auto flex max-w-[1006px] flex-col gap-6 px-5 py-8 md:grid md:grid-cols-[65%_1fr] md:items-center md:px-11">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-[76px]">
            <a href="{{ route('home') }}" aria-label="GasVote — beranda">
                <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-7 w-auto">
            </a>
            <p class="text-[10px] text-muted">Kuota terisi. Dukungan berarti.</p>
        </div>

        <div class="text-[10px] text-muted md:text-left">
            <ul class="flex flex-wrap gap-4">
                <li><a href="{{ route('pages.show', 'bantuan') }}" class="hover:text-brand">Bantuan</a></li>
                <li><a href="{{ route('pages.show', 'syarat-ketentuan') }}" class="hover:text-brand">Syarat &amp; ketentuan</a></li>
                <li><a href="{{ route('pages.show', 'privasi') }}" class="hover:text-brand">Privasi</a></li>
            </ul>
            <p class="mt-2">© 2026 GasVote. Semua punya suara.</p>
        </div>
    </div>
</footer>
