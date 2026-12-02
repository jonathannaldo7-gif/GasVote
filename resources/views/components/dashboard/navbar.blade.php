@props(['user', 'active' => 'dashboard'])

<header class="mx-auto max-w-341.5 px-5 lg:px-15">
    <nav class="flex h-20.5 items-center justify-between border-b border-line" aria-label="Navigasi dashboard">
        <a href="{{ route('dashboard') }}" class="shrink-0" aria-label="GasVote — dashboard">
            <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-auto w-38.5">
        </a>

        <ul class="hidden items-center gap-10 text-[13px] lg:flex xl:gap-12">
            <li>
                <a href="{{ route('dashboard') }}" @if ($active === 'dashboard') aria-current="page" @endif @class(['relative py-2.5', 'font-bold text-auth-brand' => $active === 'dashboard', 'font-medium text-[#64748B] hover:text-auth-brand' => $active !== 'dashboard'])>
                    Dashboard
                    @if ($active === 'dashboard')
                        <span class="absolute right-0 -bottom-0.5 left-0 h-[2.5px] rounded-full bg-auth-brand" aria-hidden="true"></span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('packages.index') }}" @if ($active === 'packages') aria-current="page" @endif @class(['relative py-2.5', 'font-bold text-auth-brand' => $active === 'packages', 'font-medium text-[#64748B] hover:text-auth-brand' => $active !== 'packages'])>
                    Paket data
                    @if ($active === 'packages')
                        <span class="absolute right-0 -bottom-0.5 left-0 h-[2.5px] rounded-full bg-auth-brand" aria-hidden="true"></span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('events.index') }}" @if ($active === 'events') aria-current="page" @endif @class(['relative py-2.5', 'font-bold text-auth-brand' => $active === 'events', 'font-medium text-[#64748B] hover:text-auth-brand' => $active !== 'events'])>
                    Event voting
                    @if ($active === 'events')
                        <span class="absolute right-0 -bottom-0.5 left-0 h-[2.5px] rounded-full bg-auth-brand" aria-hidden="true"></span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('wallet.index') }}" @if ($active === 'wallet') aria-current="page" @endif @class(['relative py-2.5', 'font-bold text-auth-brand' => $active === 'wallet', 'font-medium text-[#64748B] hover:text-auth-brand' => $active !== 'wallet'])>
                    Dompet
                    @if ($active === 'wallet')
                        <span class="absolute right-0 -bottom-0.5 left-0 h-[2.5px] rounded-full bg-auth-brand" aria-hidden="true"></span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('history.index') }}" @if ($active === 'history') aria-current="page" @endif @class(['relative py-2.5', 'font-bold text-auth-brand' => $active === 'history', 'font-medium text-[#64748B] hover:text-auth-brand' => $active !== 'history'])>
                    Riwayat
                    @if ($active === 'history')
                        <span class="absolute right-0 -bottom-0.5 left-0 h-[2.5px] rounded-full bg-auth-brand" aria-hidden="true"></span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="flex items-center gap-3 sm:gap-5">
            <a href="{{ route('wallet.index') }}" class="inline-flex h-10.5 items-center gap-2 rounded-xl bg-auth-panel px-4 text-[13px] font-bold text-auth-brand sm:min-w-43">
                <svg viewBox="0 0 24 24" class="size-3.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
                <span><span data-navbar-balance>{{ $user['balance'] }}</span> suara</span>
            </a>

            <div class="relative">
                <button
                    type="button"
                    data-profile-toggle
                    aria-expanded="false"
                    aria-controls="dashboard-profile-menu"
                    @class([
                        'relative inline-flex cursor-pointer items-center gap-1.5 py-2.5 text-[13px] font-bold transition',
                        'text-auth-brand' => $active === 'profile',
                        'text-[#0F172A] hover:text-auth-brand' => $active !== 'profile',
                    ])
                >
                    <span class="hidden sm:inline">{{ $user['name'] }}</span>
                    <span class="sm:hidden">{{ $user['first_name'] }}</span>
                    <svg viewBox="0 0 16 16" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                    @if ($active === 'profile')
                        <span class="absolute right-0 -bottom-0.5 left-0 h-[2.5px] rounded-full bg-auth-brand" aria-hidden="true"></span>
                    @endif
                </button>

                <div id="dashboard-profile-menu" data-profile-menu class="hidden absolute top-full right-0 z-20 mt-2 w-44 rounded-xl border border-line bg-white p-1.5 text-xs font-semibold shadow-lg" role="menu">
                    <a href="{{ route('profile.index') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Profil &amp; akun</a>
                    <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Beranda</a>
                    <a href="{{ route('packages.index') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Paket data</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-auth-brand hover:bg-auth-panel" role="menuitem">Keluar</button>
                    </form>
                </div>
            </div>

            <button type="button" class="grid size-9 place-items-center rounded-lg border border-line bg-white lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="dashboard-mobile-menu" aria-label="Buka menu">
                <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
            </button>
        </div>
    </nav>

    <div id="dashboard-mobile-menu" class="hidden border-b border-line py-4 lg:hidden" data-nav-menu>
        <ul class="grid gap-3 text-sm font-semibold">
            <li><a href="{{ route('dashboard') }}" @class(['text-auth-brand' => $active === 'dashboard', 'text-[#64748B]' => $active !== 'dashboard'])>Dashboard</a></li>
            <li><a href="{{ route('packages.index') }}" @class(['text-auth-brand' => $active === 'packages', 'text-[#64748B]' => $active !== 'packages'])>Paket data</a></li>
            <li><a href="{{ route('events.index') }}" @class(['text-auth-brand' => $active === 'events', 'text-[#64748B]' => $active !== 'events'])>Event voting</a></li>
            <li><a href="{{ route('wallet.index') }}" @class(['text-auth-brand' => $active === 'wallet', 'text-[#64748B]' => $active !== 'wallet'])>Dompet</a></li>
            <li><a href="{{ route('history.index') }}" @class(['text-auth-brand' => $active === 'history', 'text-[#64748B]' => $active !== 'history'])>Riwayat</a></li>
        </ul>
    </div>
</header>
