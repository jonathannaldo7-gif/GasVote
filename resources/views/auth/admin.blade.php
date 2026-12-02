<x-layouts.auth title="Masuk ruang admin — GasVote">
    <x-auth.header heading="Masuk ruang admin." subtitle="Kelola paket data, event, dan suara dengan aman." />

    <div class="mt-[26px]">
        <span class="inline-flex h-[40px] w-[230px] items-center rounded-xl bg-auth-panel px-4 text-[11px] font-bold tracking-wide text-auth-brand uppercase">
            AKSES ADMINISTRATOR
        </span>
    </div>

    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-[36px] grid gap-[20px]" data-validate-form novalidate>
        @csrf

        <x-auth.field label="Email admin" name="admin_email" type="email" placeholder="Masukkan email admin" autocomplete="email" />
        <x-auth.field label="Kata sandi" name="admin_password" type="password" placeholder="••••••••••••" autocomplete="current-password" :password="true" />

        <div class="mt-1 flex items-center justify-between">
            <x-auth.remember-me />
            <a href="{{ route('password.request') }}" class="text-xs font-bold text-auth-brand hover:underline">Lupa kata sandi?</a>
        </div>

        <x-auth.primary-button class="mt-3">Masuk dashboard admin</x-auth.primary-button>

        <p class="mt-2 text-xs leading-[19px] text-[#64748B]">
            Halaman ini khusus administrator GasVote.<br>
            Hubungi pengelola jika mengalami kendala akses.
        </p>

        <p class="mt-[58px] pb-6 text-xs font-semibold text-auth-brand">
            Pengguna biasa?
            <a href="{{ route('login') }}" class="font-bold hover:underline">Masuk sebagai user →</a>
        </p>
    </form>
</x-layouts.auth>
