@php
    $isRegister = $initialTab === 'register' || $errors->hasAny(['register_name', 'register_email', 'register_password', 'register_password_confirmation', 'terms']);
    $pageTitle = $isRegister ? 'Daftar — GasVote' : 'Masuk — GasVote';
    $heading = $isRegister ? 'Mulai dukunganmu.' : 'Gas masuk lagi!';
    $subtitle = $isRegister ? 'Satu akun, banyak cara mendukung jagoanmu.' : 'Kuota lancar, dukungan terus berjalan.';
@endphp

<x-layouts.auth :title="$pageTitle">
    <x-auth.header :heading="$heading" :subtitle="$subtitle" />

    <div data-auth-tabs>
        <x-auth.tabs :active="$isRegister ? 'register' : 'login'" />

        {{-- Login --}}
        <form id="panel-login" method="POST" action="{{ route('login.store') }}" role="tabpanel" aria-labelledby="tab-login" @class(['mt-[34px] grid gap-[20px]', 'hidden' => $isRegister]) data-auth-panel="login" data-validate-form novalidate>
            @csrf

            <x-auth.field label="Email atau username" name="login" placeholder="Masukkan email atau username kamu" autocomplete="username" />
            <x-auth.field label="Kata sandi" name="login_password" type="password" placeholder="••••••••••••" autocomplete="current-password" :password="true" />

            <div class="mt-1 flex items-center justify-between">
                <x-auth.remember-me />
                <a href="{{ route('password.request') }}" class="text-xs font-bold text-auth-brand hover:underline">Lupa kata sandi?</a>
            </div>

            <x-auth.primary-button class="mt-3">Masuk dashboard user</x-auth.primary-button>

            <p class="mt-2 text-xs text-[#64748B]">Belum punya akun? Pilih tab Register untuk mendaftar.</p>

            <p class="mt-[76px] pb-6 text-xs font-semibold text-auth-brand">
                Kamu pengelola?
                <a href="{{ route('admin.login') }}" class="font-bold hover:underline">Masuk sebagai admin →</a>
            </p>
        </form>

        {{-- Register --}}
        <form id="panel-register" method="POST" action="{{ route('register.store') }}" role="tabpanel" aria-labelledby="tab-register" @class(['mt-[34px] grid gap-[18px]', 'hidden' => ! $isRegister]) data-auth-panel="register" data-validate-form novalidate>
            @csrf

            <x-auth.field label="Nama lengkap" name="register_name" placeholder="Masukkan nama lengkap kamu" autocomplete="name" />
            <x-auth.field label="Email" name="register_email" type="email" placeholder="Masukkan alamat email kamu" autocomplete="email" />
            <x-auth.field label="Kata sandi" name="register_password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" :minlength="8" :password="true" />
            <x-auth.field label="Konfirmasi kata sandi" name="register_password_confirmation" type="password" placeholder="Ulangi kata sandi" autocomplete="new-password" match="register_password" :password="true" />

            <div class="mt-1 grid gap-1.5">
                <label class="inline-flex cursor-pointer items-center gap-3 text-xs text-[#64748B]">
                    <input id="register_terms" type="checkbox" name="terms" value="1" checked required aria-describedby="register_terms-error" class="peer sr-only">
                    <span class="grid size-[18px] shrink-0 place-items-center rounded-[4px] border border-auth-border bg-white text-white peer-checked:border-auth-brand peer-checked:bg-auth-brand peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-auth-brand [&>svg]:opacity-0 peer-checked:[&>svg]:opacity-100">
                        <svg viewBox="0 0 12 12" class="size-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 6.2l2.2 2.2 4.8-4.8"/></svg>
                    </span>
                    <span>Saya menyetujui <a href="{{ route('pages.show', 'syarat-ketentuan') }}" class="hover:text-auth-brand hover:underline">Syarat &amp; Ketentuan</a> dan <a href="{{ route('pages.show', 'privasi') }}" class="hover:text-auth-brand hover:underline">Kebijakan Privasi</a>.</span>
                </label>
                <p id="register_terms-error" @class(['text-xs text-red-500', 'hidden' => ! $errors->has('terms')]) role="alert">{{ $errors->first('terms') }}</p>
            </div>

            <x-auth.primary-button class="mt-2">Buat akun GasVote</x-auth.primary-button>

            <p class="mt-2 pb-4 text-xs text-[#64748B]">Pendaftaran hanya untuk pengguna. Akun admin dikelola internal.</p>
        </form>
    </div>
</x-layouts.auth>
