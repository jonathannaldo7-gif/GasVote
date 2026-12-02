<x-admin.layout :admin="$admin" active="profile" breadcrumb="Profil admin" title="Profil Admin — GasVote">
    <div data-admin-profile-root>
        <section aria-labelledby="admin-profile-heading">
            <p class="text-[11px] font-bold tracking-wider text-auth-brand uppercase">PROFIL &amp; KEAMANAN PENGELOLA</p>
            <h1 id="admin-profile-heading" class="mt-2 text-[28px] leading-[1.2] font-extrabold tracking-tight text-[#0F172A] lg:text-[34px]">
                Ruang kendali tetap aman.
            </h1>
            <p class="mt-2 text-[13.5px] text-[#64748B]">
                Kelola identitas administrator, cakupan wewenang operasional GasVote, dan keamanan sesi kerja.
            </p>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-[316px_minmax(0,1fr)] lg:items-start">
            <div class="grid gap-6">
                <section class="rounded-[22px] bg-auth-panel p-6" aria-label="Ringkasan profil pengelola">
                    <div class="flex items-center gap-3.5">
                        <div class="grid size-[62px] shrink-0 place-items-center rounded-full bg-auth-brand text-[20px] font-extrabold text-white" aria-hidden="true">
                            {{ $initials }}
                        </div>

                        <div class="min-w-0">
                            <span class="inline-flex h-[26px] items-center rounded-full bg-[#D5F66B] px-3 text-[10px] font-extrabold tracking-wide text-[#0F172A] uppercase">
                                {{ $badge }}
                            </span>
                            <p class="mt-1.5 text-[11px] text-[#475569]">ID Pengelola: {{ $manager_id }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h2 class="text-[20px] font-extrabold text-[#0F172A]">{{ $admin['name'] }}</h2>
                        <p class="mt-0.5 text-xs text-[#64748B]">{{ $admin['email'] }}</p>
                    </div>

                    <dl class="mt-4 grid gap-3">
                        <div>
                            <dt class="text-[11px] text-[#64748B]">Divisi operasional</dt>
                            <dd class="mt-0.5 text-xs font-extrabold text-[#0F172A]">{{ $division }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-[#64748B]">Login terakhir</dt>
                            <dd class="mt-0.5 text-xs font-bold text-auth-brand">{{ $last_login }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                        <button
                            type="button"
                            data-admin-profile-action="Unggah foto profil pengelola siap dibuka (mode pratinjau desain)."
                            class="inline-flex h-[38px] cursor-pointer items-center justify-center rounded-xl bg-white px-4 text-xs font-bold text-[#0F172A] transition hover:text-auth-brand"
                        >
                            Ubah foto profil
                        </button>

                        <a href="{{ route('admin.audit') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-auth-brand hover:underline">
                            Audit log
                            <x-icon-arrow class="size-2.5" />
                        </a>
                    </div>
                </section>

                <section class="rounded-[22px] bg-white p-6" aria-labelledby="admin-permissions-heading">
                    <h2 id="admin-permissions-heading" class="text-[17px] font-extrabold text-[#0F172A]">Cakupan wewenang</h2>
                    <p class="mt-1 text-[11.5px] text-[#64748B]">Hak akses aktif sesuai standar integritas GasVote.</p>

                    <ul class="mt-4 grid gap-2.5">
                        @foreach ($permissions as $permission)
                            @if ($permission['locked'])
                                <li class="flex items-center gap-2.5 rounded-xl bg-[#F3EDFD] px-3.5 py-2.5 text-xs font-bold text-auth-brand">
                                    <span class="grid size-5 shrink-0 place-items-center rounded-full bg-auth-panel" aria-hidden="true">
                                        <span class="size-2 rounded-full bg-auth-brand"></span>
                                    </span>
                                    {{ $permission['label'] }}
                                </li>
                            @else
                                <li class="flex items-center gap-2.5 rounded-xl bg-auth-bg px-3.5 py-2.5 text-xs font-bold text-[#0F172A]">
                                    <span class="grid size-5 shrink-0 place-items-center rounded-full bg-[#DCFCE7] text-[#15803D]" aria-hidden="true">
                                        <svg viewBox="0 0 16 16" class="size-3" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 8.5 3.2 3.2L13 4.8"/></svg>
                                    </span>
                                    {{ $permission['label'] }}
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </section>

                <section class="rounded-[22px] bg-white p-6" aria-labelledby="admin-session-heading">
                    <h2 id="admin-session-heading" class="text-[17px] font-extrabold text-[#0F172A]">Sesi ruang kendali</h2>
                    <p class="mt-1.5 text-xs font-semibold text-[#0F172A]">{{ $session['device'] }}</p>
                    <p class="mt-1 text-[11px] text-[#64748B]">{{ $session['security'] }}</p>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex h-[40px] cursor-pointer items-center gap-2 rounded-xl bg-[#FEECEC] px-5 text-xs font-bold text-[#DC2626] transition hover:bg-[#FDD8D8]"
                        >
                            <span aria-hidden="true">←</span> Keluar ruang admin
                        </button>
                    </form>
                </section>
            </div>

            <div class="grid gap-6">
                <section class="rounded-[22px] bg-white p-7" aria-labelledby="admin-account-heading">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 id="admin-account-heading" class="text-[19px] font-extrabold text-[#0F172A]">Data akun pengelola</h2>
                            <p class="mt-1 text-xs text-[#64748B]">Identitas ini tercatat otomatis pada setiap perubahan event, kandidat, dan paket data.</p>
                        </div>

                        <span class="inline-flex h-[30px] shrink-0 items-center gap-1.5 rounded-lg bg-[#ECFDF5] px-3.5 text-[11.5px] font-bold text-[#15803D]">
                            <svg viewBox="0 0 16 16" class="size-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8.5 3.2 3.2L13 4.8"/></svg>
                            Akun terverifikasi
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.profile.update') }}" class="mt-5 grid gap-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="admin-full-name" class="block text-xs font-bold text-[#0F172A]">Nama lengkap pengelola</label>
                                <input
                                    id="admin-full-name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $admin['name']) }}"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div>
                                <label for="admin-role-placement" class="block text-xs font-bold text-[#0F172A]">Peran &amp; penempatan</label>
                                <input
                                    id="admin-role-placement"
                                    type="text"
                                    value="{{ $role_placement }}"
                                    readonly
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-[#F4F1E8] px-4 text-[13px] font-medium text-[#475569] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="admin-work-email" class="block text-xs font-bold text-[#0F172A]">Email kerja resmi</label>
                                <input
                                    id="admin-work-email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', $admin['email']) }}"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div>
                                <label for="admin-emergency-contact" class="block text-xs font-bold text-[#0F172A]">Kontak darurat operasional</label>
                                <input
                                    id="admin-emergency-contact"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone', $emergency_contact) }}"
                                    class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="admin-audit-signature" class="block text-xs font-bold text-[#0F172A]">Tanda tangan log audit otomatis</label>
                            <input
                                id="admin-audit-signature"
                                type="text"
                                value="{{ $audit_signature }}"
                                class="mt-1.5 h-[44px] w-full rounded-xl border border-[#E6E2D8] bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                            >
                        </div>

                        @if (session('admin_profile_status'))
                            <p class="rounded-xl bg-[#ECFDF5] px-4 py-2.5 text-xs font-semibold text-[#15803D]" role="status">{{ session('admin_profile_status') }}</p>
                        @endif

                        @if ($errors->any())
                            <p class="rounded-xl bg-[#FEECEC] px-4 py-2.5 text-xs font-semibold text-[#DC2626]" role="alert">{{ $errors->first() }}</p>
                        @endif

                        <p class="hidden rounded-xl bg-auth-bg px-4 py-2.5 text-xs font-semibold text-auth-brand" data-admin-profile-notice></p>

                        <div class="mt-1 flex flex-wrap items-center gap-3">
                            <button
                                type="submit"
                                class="inline-flex h-[44px] min-w-[164px] cursor-pointer items-center justify-center rounded-xl bg-auth-brand px-6 text-[13px] font-bold text-white transition hover:bg-[#5E41B5]"
                            >
                                Simpan perubahan
                            </button>

                            <button
                                type="reset"
                                class="inline-flex h-[44px] min-w-[100px] cursor-pointer items-center justify-center rounded-xl border border-[#E6E2D8] bg-auth-bg px-6 text-[13px] font-bold text-[#0F172A] transition hover:bg-[#EFECE3]"
                            >
                                Batalkan
                            </button>
                        </div>
                    </form>
                </section>

                <section class="rounded-[22px] bg-white p-7" aria-labelledby="admin-security-heading">
                    <h2 id="admin-security-heading" class="text-[19px] font-extrabold text-[#0F172A]">Keamanan kredensial &amp; jejak aktivitas</h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#EFECE3] bg-auth-bg px-4 py-4">
                            <div>
                                <p class="text-[13px] font-extrabold text-[#0F172A]">{{ $security['two_factor_title'] }}</p>
                                <p class="mt-1 text-[11px] text-[#64748B]">{{ $security['two_factor_caption'] }}</p>
                            </div>

                            <span class="inline-flex h-[30px] shrink-0 items-center gap-1 rounded-lg bg-[#ECFDF5] px-3 text-[11.5px] font-bold text-[#15803D]">
                                <svg viewBox="0 0 16 16" class="size-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8.5 3.2 3.2L13 4.8"/></svg>
                                {{ $security['two_factor_status'] }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#EFECE3] bg-auth-bg px-4 py-4">
                            <div>
                                <p class="text-[13px] font-extrabold text-[#0F172A]">{{ $security['password_title'] }}</p>
                                <p class="mt-1 text-[11px] text-[#64748B]">{{ $security['password_caption'] }}</p>
                            </div>

                            <button
                                type="button"
                                data-admin-password-toggle
                                aria-expanded="false"
                                aria-controls="admin-password-panel"
                                class="inline-flex h-[32px] shrink-0 cursor-pointer items-center justify-center rounded-lg bg-auth-panel px-3.5 text-[11.5px] font-bold text-auth-brand transition hover:bg-[#DED0FA]"
                            >
                                Ubah sandi
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.profile.password') }}" id="admin-password-panel" class="mt-4 hidden rounded-2xl border border-[#EFECE3] bg-auth-bg p-4" data-admin-password-panel>
                        @csrf
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="admin-current-password" class="block text-xs font-bold text-[#0F172A]">Kata sandi saat ini</label>
                                <input id="admin-current-password" name="current_password" type="password" required placeholder="Masukkan kata sandi saat ini" class="mt-1.5 h-[40px] w-full rounded-xl border border-[#E6E2D8] bg-white px-3.5 text-xs text-[#0F172A] focus:outline-2 focus:outline-auth-brand">
                            </div>

                            <div>
                                <label for="admin-new-password" class="block text-xs font-bold text-[#0F172A]">Kata sandi baru</label>
                                <input id="admin-new-password" name="new_password" type="password" required minlength="8" placeholder="Minimal 8 karakter" class="mt-1.5 h-[40px] w-full rounded-xl border border-[#E6E2D8] bg-white px-3.5 text-xs text-[#0F172A] focus:outline-2 focus:outline-auth-brand">
                            </div>
                        </div>

                        <div class="mt-3 flex justify-end gap-2">
                            <button type="button" data-admin-password-cancel class="h-[36px] cursor-pointer rounded-lg border border-[#E6E2D8] bg-white px-4 text-xs font-bold text-[#0F172A]">Batal</button>
                            <button type="submit" class="h-[36px] cursor-pointer rounded-lg bg-auth-brand px-4 text-xs font-bold text-white hover:bg-[#5E41B5]">Simpan sandi baru</button>
                        </div>
                    </form>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="text-[13px] font-extrabold text-[#0F172A]">Jejak aktivitas akun ini (3 terakhir)</h3>

                            <a href="{{ route('admin.audit') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-auth-brand hover:underline">
                                Buka Audit voting lengkap
                                <x-icon-arrow class="size-2.5" />
                            </a>
                        </div>

                        <ul class="mt-3 grid gap-3">
                            @foreach ($activities as $activity)
                                <li class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#EFECE3] bg-auth-bg px-4 py-3.5">
                                    <div>
                                        <p class="text-[13px] font-extrabold text-[#0F172A]">{{ $activity['title'] }}</p>
                                        <p class="mt-1 text-[11px] text-[#64748B]">{{ $activity['meta'] }}</p>
                                    </div>

                                    @if ($activity['badge_type'] === 'green')
                                        <span class="inline-flex h-[28px] shrink-0 items-center rounded-lg bg-[#ECFDF5] px-3 text-[10.5px] font-extrabold tracking-wide text-[#15803D] uppercase">
                                            {{ $activity['badge'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex h-[28px] shrink-0 items-center rounded-lg bg-auth-panel px-3 text-[10.5px] font-extrabold tracking-wide text-auth-brand uppercase">
                                            {{ $activity['badge'] }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-admin.layout>
