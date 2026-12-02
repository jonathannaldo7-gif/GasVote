@props(['admin', 'active' => 'overview', 'breadcrumb' => 'Dashboard admin', 'title' => 'Dashboard Admin — GasVote'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <div class="mx-auto flex min-h-screen max-w-[1440px] flex-col lg:flex-row">
        <aside class="flex w-full shrink-0 flex-col justify-between border-b border-[#EAE7DE] bg-white lg:w-[244px] lg:border-r lg:border-b-0" aria-label="Sidebar admin">
            <div>
                <div class="flex h-[76px] items-center justify-between px-6">
                    <a href="{{ route('admin.dashboard') }}" class="shrink-0" aria-label="GasVote — admin">
                        <img src="{{ asset('images/logo-gasvote.png') }}" alt="GasVote" class="h-auto w-[138px]">
                    </a>

                    <button type="button" class="grid size-9 place-items-center rounded-lg border border-[#EAE7DE] bg-white lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="admin-sidebar-nav" aria-label="Buka menu admin">
                        <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
                    </button>
                </div>

                <div id="admin-sidebar-nav" class="hidden pb-5 lg:block lg:pb-0" data-nav-menu>
                    <p class="mt-3 px-6 text-[10.5px] font-bold tracking-wider text-[#64748B] uppercase">ADMIN WORKSPACE</p>

                    <nav class="mt-3 grid gap-1 px-4" aria-label="Menu admin">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            @if ($active === 'overview') aria-current="page" @endif
                            @class([
                                'flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] transition',
                                'bg-auth-panel font-bold text-auth-brand' => $active === 'overview',
                                'font-medium text-[#64748B] hover:bg-auth-bg hover:text-[#0F172A]' => $active !== 'overview',
                            ])
                        >
                            <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="5" height="5" rx="1"/><rect x="9" y="2" width="5" height="5" rx="1"/><rect x="2" y="9" width="5" height="5" rx="1"/><rect x="9" y="9" width="5" height="5" rx="1"/></svg>
                            Ringkasan
                        </a>

                        <a
                            href="{{ route('admin.events') }}"
                            @if ($active === 'events') aria-current="page" @endif
                            @class([
                                'flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] transition',
                                'bg-auth-panel font-bold text-auth-brand' => $active === 'events',
                                'font-medium text-[#64748B] hover:bg-auth-bg hover:text-[#0F172A]' => $active !== 'events',
                            ])
                        >
                            <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M8 2l5.5 6L8 14 2.5 8 8 2z"/><circle cx="8" cy="8" r="1.2" fill="currentColor" stroke="none"/></svg>
                            Kelola event
                        </a>

                        <a href="{{ route('admin.events') }}#kandidat" class="flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] font-medium text-[#64748B] transition hover:bg-auth-bg hover:text-[#0F172A]">
                            <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.5 7.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/><path d="M1.5 13.5c0-2 1.8-3.5 4-3.5s4 1.5 4 3.5"/><path d="M11 4.5a2 2 0 1 1 0 4"/><path d="M14.5 13.5c0-1.6-1.1-2.9-2.7-3.3"/></svg>
                            Kandidat
                        </a>

                        <a href="{{ route('admin.events') }}#paket-telkomsel" class="flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] font-medium text-[#64748B] transition hover:bg-auth-bg hover:text-[#0F172A]">
                            <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="12" height="10" rx="1.8"/><path d="M5 7h6M5 10h4"/></svg>
                            Paket Telkomsel
                        </a>

                        <a
                            href="{{ route('admin.audit') }}"
                            @if ($active === 'audit') aria-current="page" @endif
                            @class([
                                'flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] transition',
                                'bg-auth-panel font-bold text-auth-brand' => $active === 'audit',
                                'font-medium text-[#64748B] hover:bg-auth-bg hover:text-[#0F172A]' => $active !== 'audit',
                            ])
                        >
                            <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 11.5 11.5 4.5M5.5 4.5h6v6"/></svg>
                            Audit voting
                        </a>

                        <a
                            href="{{ route('admin.profile') }}"
                            @if ($active === 'profile') aria-current="page" @endif
                            @class([
                                'flex h-[42px] items-center gap-3 rounded-xl px-3.5 text-[13px] transition',
                                'bg-auth-panel font-bold text-auth-brand' => $active === 'profile',
                                'font-medium text-[#64748B] hover:bg-auth-bg hover:text-[#0F172A]' => $active !== 'profile',
                            ])
                        >
                            <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="2.2"/><path d="M8 1.8v1.4M8 12.8v1.4M2.7 4.9l1.2.7M12.1 10.4l1.2.7M2.7 11.1l1.2-.7M12.1 5.6l1.2-.7"/></svg>
                            Profil admin
                        </a>
                    </nav>
                </div>
            </div>

            <div class="hidden px-4 pb-6 lg:block">
                <div class="rounded-2xl bg-[#D5F66B] p-5">
                    <p class="text-[13.5px] leading-snug font-extrabold text-[#0F172A]">Data rapi, event happy.</p>
                    <p class="mt-1.5 text-[11.5px] leading-relaxed text-[#1E293B]">Kelola setiap dukungan dengan transparan.</p>
                </div>

                <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-2 px-2 text-xs font-semibold text-[#64748B] hover:text-auth-brand">
                    <span aria-hidden="true">←</span> Kembali ke website
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header id="topbar-admin" class="flex h-[76px] items-center justify-between border-b border-[#EAE7DE] bg-white px-6 lg:px-10">
                <nav class="text-xs font-medium text-[#64748B]" aria-label="Breadcrumb">
                    <span>Workspace</span>
                    <span class="mx-1.5 text-[#94A3B8]" aria-hidden="true">/</span>
                    <span class="text-[#475569]">{{ $breadcrumb }}</span>
                </nav>

                <div class="relative">
                    <button
                        type="button"
                        data-profile-toggle
                        aria-expanded="false"
                        aria-controls="admin-profile-menu"
                        @class([
                            'inline-flex h-[40px] cursor-pointer items-center gap-2 rounded-xl px-4 text-xs font-bold transition',
                            'bg-auth-panel text-auth-brand' => $active === 'profile',
                            'bg-auth-bg text-[#0F172A] hover:text-auth-brand' => $active !== 'profile',
                        ])
                    >
                        <span>{{ $admin['name'] }} · Admin</span>
                        <svg viewBox="0 0 16 16" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                    </button>

                    <div id="admin-profile-menu" data-profile-menu class="hidden absolute top-full right-0 z-20 mt-2 w-48 rounded-xl border border-[#EAE7DE] bg-white p-1.5 text-xs font-semibold shadow-lg" role="menu">
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Ringkasan</a>
                        <a href="{{ route('admin.events') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Kelola event</a>
                        <a href="{{ route('admin.audit') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Audit voting</a>
                        <a href="{{ route('admin.profile') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Profil admin</a>
                        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-[#0F172A] hover:bg-auth-panel hover:text-auth-brand" role="menuitem">Kembali ke website</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-auth-brand hover:bg-auth-panel" role="menuitem">Keluar</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 bg-auth-bg px-6 py-8 lg:px-10 lg:py-9">
                {{ $slot }}

                <div class="mt-6 rounded-2xl bg-[#D5F66B] p-5 lg:hidden">
                    <p class="text-[13.5px] font-extrabold text-[#0F172A]">Data rapi, event happy.</p>
                    <p class="mt-1 text-[11.5px] text-[#1E293B]">Kelola setiap dukungan dengan transparan.</p>
                    <a href="{{ route('home') }}" class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-[#0F172A] hover:text-auth-brand">
                        <span aria-hidden="true">←</span> Kembali ke website
                    </a>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
