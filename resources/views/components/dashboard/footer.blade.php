<footer class="mx-auto mt-9 max-w-[1366px] px-5 pb-9 lg:px-[60px]">
    <div class="flex flex-col gap-6 border-t border-[#EAE7DE] pt-7 md:grid md:grid-cols-[65%_1fr] md:items-center">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-[76px]">
            <a href="{{ route('dashboard') }}" aria-label="GasVote — dashboard">
                <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-7 w-auto">
            </a>
            <p class="text-[11.5px] text-[#64748B]">Kuota terisi. Dukungan berarti.</p>
        </div>

        <div class="text-[11px] text-[#64748B]">
            <ul class="flex flex-wrap gap-4">
                <li><a href="{{ route('pages.show', 'bantuan') }}" class="hover:text-auth-brand">Bantuan</a></li>
                <li><a href="{{ route('pages.show', 'syarat-ketentuan') }}" class="hover:text-auth-brand">Syarat &amp; ketentuan</a></li>
                <li><a href="{{ route('pages.show', 'privasi') }}" class="hover:text-auth-brand">Privasi</a></li>
            </ul>
            <p class="mt-2">© 2026 GasVote. Semua punya suara.</p>
        </div>
    </div>
</footer>
