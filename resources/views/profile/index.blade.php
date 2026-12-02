<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil &amp; Pengaturan Akun — GasVote</title>
    <link rel="icon" href="{{ asset('images/logo-gasvote.png') }}" type="image/png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth-bg font-sans text-[#0F172A] antialiased">
    <x-dashboard.navbar :user="$user" active="profile" />

    <main class="mx-auto max-w-[1366px] px-5 pt-9 lg:px-[60px]" data-profile-root>
        <section aria-labelledby="profile-heading">
            <p class="text-[11px] font-bold tracking-wider text-auth-brand uppercase">PROFIL &amp; PENGATURAN AKUN</p>
            <h1 id="profile-heading" class="mt-2 text-[32px] leading-[1.18] font-extrabold tracking-tight text-[#0F172A] lg:text-[40px]">
                Akun rapi, dukungan makin pasti.
            </h1>
            <p class="mt-2.5 text-[15px] text-[#64748B]">
                Kelola identitas akun, nomor Telkomsel tujuan utama, keamanan kata sandi, dan preferensi notifikasi event.
            </p>
        </section>

        <div class="mt-7 grid gap-6 lg:grid-cols-[364px_minmax(0,1fr)] lg:items-start">
            <div class="grid gap-6">
                <section class="rounded-[24px] bg-auth-panel p-7" aria-label="Ringkasan akun">
                    <div class="flex items-center gap-4">
                        <div class="grid size-[68px] shrink-0 place-items-center rounded-full bg-auth-brand text-[22px] font-extrabold text-white" aria-hidden="true">
                            {{ $initials }}
                        </div>

                        <div class="min-w-0">
                            <span class="inline-flex h-[30px] items-center gap-1.5 rounded-full bg-white px-3.5 text-xs font-bold text-[#0F172A]">
                                <svg viewBox="0 0 24 24" class="size-3 shrink-0 text-auth-brand" fill="currentColor" aria-hidden="true"><path d="M12 2l2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6z"/></svg>
                                {{ $badge }}
                            </span>
                            <p class="mt-2 text-[11px] text-[#64748B]">ID Akun: {{ $account_id }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h2 class="text-[21px] font-extrabold text-[#0F172A]">{{ $user['name'] }}</h2>
                        <p class="mt-1 text-xs text-[#64748B]">{{ $user['email'] }} · {{ $joined_label }}</p>
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-3">
                        <div>
                            <p class="text-[22px] leading-none font-extrabold text-[#0F172A]">{{ $user['balance'] }}</p>
                            <p class="mt-1.5 text-[11px] text-[#64748B]">Saldo suara</p>
                        </div>

                        <div>
                            <p class="text-[22px] leading-none font-extrabold text-[#0F172A]">{{ $quota_purchased }}</p>
                            <p class="mt-1.5 text-[11px] text-[#64748B]">Kuota dibeli</p>
                        </div>

                        <div>
                            <p class="text-[22px] leading-none font-extrabold text-auth-brand">{{ $votes_sent }}</p>
                            <p class="mt-1.5 text-[11px] text-[#64748B]">Suara dikirim</p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                        <button
                            type="button"
                            data-profile-action="Unggah foto profil baru siap digunakan (mode pratinjau desain)."
                            class="inline-flex h-[40px] cursor-pointer items-center justify-center rounded-xl bg-white px-5 text-xs font-bold text-[#0F172A] transition hover:text-auth-brand"
                        >
                            Ubah foto profil
                        </button>

                        <a href="{{ route('wallet.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-auth-brand hover:underline">
                            Lihat dompet
                            <x-icon-arrow class="size-2.5" />
                        </a>
                    </div>
                </section>

                <section class="rounded-[24px] bg-white p-7" aria-labelledby="saved-phone-heading">
                    <h2 id="saved-phone-heading" class="text-[17px] font-extrabold text-[#0F172A]">Nomor Telkomsel tersimpan</h2>
                    <p class="mt-1 text-xs text-[#64748B]">Otomatis terisi saat kamu membeli paket data baru.</p>

                    <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-[#EFECE3] bg-auth-bg px-4 py-3.5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[13.5px] font-extrabold tracking-wide text-[#0F172A]">{{ $saved_phone['number'] }}</span>
                                <x-telkomsel-logo class="shrink-0" />
                            </div>
                            <p class="mt-1 text-[11px] text-[#64748B]">{{ $saved_phone['meta'] }}</p>
                        </div>

                        <span class="inline-flex h-[28px] shrink-0 items-center gap-1 rounded-lg bg-[#ECFDF5] px-2.5 text-[11px] font-bold text-[#15803D]">
                            <svg viewBox="0 0 16 16" class="size-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8.5 3.2 3.2L13 4.8"/></svg>
                            {{ $saved_phone['badge'] }}
                        </span>
                    </div>

                    <button
                        type="button"
                        data-profile-action="Tambah nomor Telkomsel cadangan siap dibuka (mode pratinjau desain)."
                        class="mt-4 inline-flex cursor-pointer items-center gap-1 text-xs font-bold text-auth-brand hover:underline"
                    >
                        + Tambah nomor Telkomsel lain
                    </button>
                </section>

                <section class="rounded-[24px] bg-white p-7" aria-labelledby="active-session-heading">
                    <h2 id="active-session-heading" class="text-[17px] font-extrabold text-[#0F172A]">Sesi perangkat aktif</h2>
                    <p class="mt-1.5 text-xs text-[#64748B]">{{ $active_session }}</p>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex h-[40px] cursor-pointer items-center gap-2 rounded-xl bg-[#FEECEC] px-5 text-xs font-bold text-[#DC2626] transition hover:bg-[#FDD8D8]"
                        >
                            <span aria-hidden="true">←</span> Keluar dari akun GasVote
                        </button>
                    </form>
                </section>
            </div>

            <div class="grid gap-6">
                <section class="rounded-[24px] bg-white p-7" aria-labelledby="personal-info-heading">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 id="personal-info-heading" class="text-[19px] font-extrabold text-[#0F172A]">Informasi pribadi</h2>

                        <span class="inline-flex h-[30px] items-center gap-1.5 rounded-lg bg-[#ECFDF5] px-3.5 text-[11.5px] font-bold text-[#15803D]">
                            <svg viewBox="0 0 16 16" class="size-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8.5 3.2 3.2L13 4.8"/></svg>
                            Email terverifikasi
                        </span>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-5">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="profile-name" class="block text-xs font-bold text-[#0F172A]">Nama lengkap</label>
                                <input
                                    id="profile-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $user['name']) }}"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div>
                                <label for="profile-username" class="block text-xs font-bold text-[#0F172A]">Username publik</label>
                                <input
                                    id="profile-username"
                                    name="username"
                                    type="text"
                                    value="{{ old('username', $username) }}"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div>
                                <label for="profile-email" class="block text-xs font-bold text-[#0F172A]">Alamat email (pengiriman bukti transaksi)</label>
                                <input
                                    id="profile-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', $user['email']) }}"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div>
                                <label for="profile-city" class="block text-xs font-bold text-[#0F172A]">Domisili komunitas</label>
                                <input
                                    id="profile-city"
                                    name="city"
                                    type="text"
                                    value="{{ old('city', $city) }}"
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>
                        </div>

                        <p class="mt-4 text-[11px] text-[#64748B]">
                            Email digunakan untuk menerima kuitansi pembelian paket data Telkomsel dan notifikasi penambahan suara.
                        </p>

                        @if (session('profile_status'))
                            <p class="mt-3 rounded-xl bg-[#ECFDF5] px-4 py-2.5 text-xs font-semibold text-[#15803D]" role="status">{{ session('profile_status') }}</p>
                        @endif

                        @if ($errors->any())
                            <p class="mt-3 rounded-xl bg-[#FEECEC] px-4 py-2.5 text-xs font-semibold text-[#DC2626]" role="alert">{{ $errors->first() }}</p>
                        @endif

                        <p class="mt-3 hidden rounded-xl bg-auth-bg px-4 py-2.5 text-xs font-semibold text-auth-brand" data-profile-notice></p>

                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <button
                                type="submit"
                                class="inline-flex h-[44px] min-w-[176px] cursor-pointer items-center justify-center rounded-xl bg-auth-brand px-6 text-[13px] font-bold text-white transition hover:bg-[#5E41B5]"
                            >
                                Simpan perubahan
                            </button>

                            <button
                                type="reset"
                                class="inline-flex h-[44px] min-w-[108px] cursor-pointer items-center justify-center rounded-xl border border-[#E6E2D8] bg-auth-bg px-6 text-[13px] font-bold text-[#0F172A] transition hover:bg-[#EFECE3]"
                            >
                                Batalkan
                            </button>
                        </div>
                    </form>
                </section>

                <section class="rounded-[24px] bg-white p-7" aria-labelledby="security-notif-heading">
                    <h2 id="security-notif-heading" class="text-[19px] font-extrabold text-[#0F172A]">Keamanan &amp; preferensi notifikasi</h2>

                    <div class="mt-5 grid gap-7 md:grid-cols-2 md:gap-0 md:divide-x md:divide-[#EAE7DE]">
                        <form method="POST" action="{{ route('profile.password') }}" class="md:pr-7">
                            @csrf
                            <h3 class="text-[13px] font-extrabold text-[#0F172A]">Ubah kata sandi</h3>

                            <div class="mt-3.5">
                                <label for="current-password" class="block text-xs font-medium text-[#64748B]">Kata sandi saat ini</label>
                                <input
                                    id="current-password"
                                    name="current_password"
                                    type="password"
                                    placeholder="••••••••••••"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div class="mt-3.5">
                                <label for="new-password" class="block text-xs font-medium text-[#64748B]">Kata sandi baru</label>
                                <input
                                    id="new-password"
                                    name="new_password"
                                    type="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                    minlength="8"
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <button
                                type="submit"
                                class="mt-4 inline-flex h-[42px] min-w-[172px] cursor-pointer items-center justify-center rounded-xl bg-auth-panel px-5 text-xs font-bold text-auth-brand transition hover:bg-[#DED0FA]"
                            >
                                Perbarui kata sandi
                            </button>
                        </form>

                        <div class="md:pl-7">
                            <h3 class="text-[13px] font-extrabold text-[#0F172A]">Preferensi pemberitahuan</h3>

                            <ul class="mt-3.5 grid gap-3">
                                @foreach ($notifications as $item)
                                    <li class="flex items-center justify-between gap-4 rounded-2xl border border-[#EFECE3] bg-auth-bg px-4 py-3.5">
                                        <div>
                                            <p class="text-[13px] font-extrabold text-[#0F172A]">{{ $item['title'] }}</p>
                                            <p class="mt-0.5 text-[11px] text-[#64748B]">{{ $item['description'] }}</p>
                                        </div>

                                        <button
                                            type="button"
                                            role="switch"
                                            aria-checked="{{ $item['enabled'] ? 'true' : 'false' }}"
                                            aria-label="{{ $item['title'] }}"
                                            data-profile-toggle-switch
                                            @class([
                                                'relative inline-flex h-[26px] w-[46px] shrink-0 cursor-pointer items-center rounded-full p-[3px] transition-colors',
                                                'bg-auth-brand' => $item['enabled'],
                                                'bg-[#CBD5E1]' => ! $item['enabled'],
                                            ])
                                        >
                                            <span
                                                data-switch-thumb
                                                @class([
                                                    'size-[20px] rounded-full bg-white shadow-xs transition-transform',
                                                    'translate-x-[20px]' => $item['enabled'],
                                                    'translate-x-0' => ! $item['enabled'],
                                                ])
                                            ></span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <x-dashboard.footer />
</body>
</html>
