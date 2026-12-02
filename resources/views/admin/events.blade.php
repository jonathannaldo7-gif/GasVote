@php
    $selectedEvent = collect($events)->firstWhere('selected', true) ?? ($events[0] ?? null);
    $avatarThemes = [
        'lavender' => 'bg-auth-panel',
        'peach' => 'bg-[#FFC9B2]',
        'lime' => 'bg-[#D5F66B]',
    ];
@endphp

<x-admin.layout :admin="$admin" active="events" breadcrumb="Kelola event" title="Kelola Event & Paket — GasVote">
    <div data-admin-events-root>
        <section class="flex flex-wrap items-start justify-between gap-4" aria-labelledby="admin-events-heading">
            <div>
                <h1 id="admin-events-heading" class="text-[28px] leading-[1.2] font-extrabold tracking-tight text-[#0F172A] lg:text-[34px]">
                    Atur panggung. Rayakan jagoan.
                </h1>
                <p class="mt-2 text-[13.5px] text-[#64748B]">
                    Kelola event, kandidat, paket data Telkomsel, dan bonus suara.
                </p>
            </div>

            <button
                type="button"
                data-modal-open="modal-create-event"
                class="inline-flex h-[44px] min-w-[158px] cursor-pointer items-center justify-center rounded-xl bg-auth-brand px-6 text-[13px] font-bold text-white transition hover:bg-[#5E41B5]"
            >
                + Buat event
            </button>
        </section>

        @if (session('admin_event_status'))
            <p class="mt-5 rounded-xl bg-[#ECFDF5] px-4 py-3 text-xs font-bold text-[#15803D]" role="status">
                {{ session('admin_event_status') }}
            </p>
        @endif

        @if ($errors->any())
            <p class="mt-5 rounded-xl bg-[#FEECEC] px-4 py-3 text-xs font-bold text-[#DC2626]" role="alert">
                {{ $errors->first() }}
            </p>
        @endif

        <section class="mt-6 grid gap-5 md:grid-cols-3" aria-label="Daftar event">
            @foreach ($events as $event)
                @php
                    $isSelected = $event['selected'];
                @endphp
                <a
                    href="{{ route('admin.events', ['event' => $event['id']]) }}"
                    @class([
                        'block rounded-[18px] border-[1.5px] p-5 text-left transition',
                        'border-[#7E61D5] bg-auth-panel' => $isSelected,
                        'border-transparent bg-white hover:border-[#7E61D5]/40' => ! $isSelected,
                    ])
                >
                    <p class="text-[15px] font-extrabold text-[#0F172A]">{{ $event['title'] }}</p>
                    <p @class([
                        'mt-2 text-xs',
                        'font-semibold text-auth-brand' => $event['status'] !== 'Selesai',
                        'font-medium text-[#64748B]' => $event['status'] === 'Selesai',
                    ])>
                        {{ $event['status'] }} · {{ $event['period'] }}
                    </p>
                </a>
            @endforeach
        </section>

        @if ($selectedEvent !== null)
            <section class="mt-6 grid gap-6 lg:grid-cols-2" aria-label="Informasi event dan kandidat">
                <div class="flex flex-col justify-between rounded-[22px] bg-white p-7">
                    <form method="POST" action="{{ route('admin.events.update') }}" id="form-update-event">
                        @csrf
                        <input type="hidden" name="event_code" value="{{ $selectedEvent['id'] }}">

                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-[19px] font-extrabold text-[#0F172A]">Informasi event</h2>
                            <span class="text-[11px] font-medium text-[#64748B]">ID: {{ $selectedEvent['id'] }}</span>
                        </div>

                        <div class="mt-5 grid gap-4">
                            <div>
                                <label for="event-name" class="block text-xs font-semibold text-[#64748B]">Nama event</label>
                                <input
                                    id="event-name"
                                    name="title"
                                    type="text"
                                    value="{{ $selectedEvent['title'] }}"
                                    required
                                    class="mt-1.5 h-[44px] w-full rounded-xl bg-auth-bg px-4 text-[13px] font-medium text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >
                            </div>

                            <div>
                                <label for="event-description" class="block text-xs font-semibold text-[#64748B]">Deskripsi</label>
                                <textarea
                                    id="event-description"
                                    name="description"
                                    rows="3"
                                    required
                                    class="mt-1.5 min-h-[78px] w-full resize-none rounded-xl bg-auth-bg px-4 py-3 text-[13px] leading-relaxed text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                >{{ $selectedEvent['description'] }}</textarea>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="event-start" class="block text-xs font-semibold text-[#64748B]">Tanggal mulai</label>
                                    <input
                                        id="event-start"
                                        name="start_date"
                                        type="text"
                                        value="{{ $selectedEvent['start_date'] }}"
                                        class="mt-1.5 h-[44px] w-full rounded-xl bg-auth-bg px-4 text-[13px] text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                    >
                                </div>

                                <div>
                                    <label for="event-end" class="block text-xs font-semibold text-[#64748B]">Tanggal berakhir</label>
                                    <input
                                        id="event-end"
                                        name="end_date"
                                        type="text"
                                        value="{{ $selectedEvent['end_date'] }}"
                                        class="mt-1.5 h-[44px] w-full rounded-xl bg-auth-bg px-4 text-[13px] text-[#0F172A] focus:outline-2 focus:outline-auth-brand"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="event-status" class="block text-xs font-semibold text-[#64748B]">Status event</label>
                                <div class="mt-1.5 flex flex-wrap items-center gap-4">
                                    <div class="inline-flex h-[44px] w-full items-center rounded-xl bg-auth-bg px-4 sm:w-[220px]">
                                        <select id="event-status" name="status" class="cursor-pointer appearance-none bg-transparent pr-5 text-[13px] font-semibold text-[#0F172A] focus:outline-none">
                                            <option value="Draft" @selected($selectedEvent['status'] === 'Draft')>Draft</option>
                                            <option value="Berlangsung" @selected($selectedEvent['status'] === 'Berlangsung')>Berlangsung</option>
                                            <option value="Selesai" @selected($selectedEvent['status'] === 'Selesai')>Selesai</option>
                                        </select>
                                        <svg viewBox="0 0 16 16" class="pointer-events-none -ml-3.5 size-3 text-[#0F172A]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                                    </div>

                                    <span class="text-[11px] text-[#64748B]">Opsi: Draft, Berlangsung, Selesai</span>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                        @if (isset($selectedEvent['model_id']))
                            <form method="POST" action="{{ route('admin.events.destroy', $selectedEvent['model_id']) }}" onsubmit="return confirm('Hapus event ini beserta seluruh kandidatnya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer text-xs font-bold text-[#B91C1C] hover:underline">
                                    Hapus event
                                </button>
                            </form>
                        @else
                            <span class="text-xs font-bold text-[#B91C1C]">Hapus event</span>
                        @endif

                        <button
                            type="submit"
                            form="form-update-event"
                            class="inline-flex h-[44px] min-w-[176px] cursor-pointer items-center justify-center rounded-xl bg-auth-brand px-6 text-[13px] font-bold text-white transition hover:bg-[#5E41B5]"
                        >
                            Simpan perubahan
                        </button>
                    </div>
                </div>

                <section id="kandidat" class="flex flex-col justify-between rounded-[22px] bg-white p-7" aria-labelledby="admin-candidates-heading">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 id="admin-candidates-heading" class="text-[19px] font-extrabold text-[#0F172A]">Kandidat</h2>

                            <button
                                type="button"
                                data-modal-open="modal-create-candidate"
                                class="inline-flex h-[40px] min-w-[152px] cursor-pointer items-center justify-center rounded-xl bg-auth-brand px-5 text-xs font-bold text-white transition hover:bg-[#5E41B5]"
                            >
                                + Tambah kandidat
                            </button>
                        </div>

                        <ul class="mt-5 grid gap-4">
                            @forelse ($candidates as $candidate)
                                <li class="flex items-center gap-4 rounded-2xl bg-auth-bg p-4">
                                    <div @class([
                                        'size-[58px] shrink-0 overflow-hidden rounded-xl',
                                        $avatarThemes[$candidate['theme']] ?? 'bg-auth-panel',
                                    ])>
                                        <img src="{{ asset($candidate['image']) }}" alt="{{ $candidate['name'] }}" class="size-full object-cover object-top">
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-[14.5px] font-extrabold text-[#0F172A]">{{ $candidate['number'] }} · {{ $candidate['name'] }}</p>
                                        <p class="mt-1 text-[11px] text-[#64748B]">{{ $candidate['bio'] }}</p>

                                        <div class="mt-2 flex justify-end gap-4 text-[11.5px] font-bold">
                                            @if (isset($candidate['id']))
                                                <button
                                                    type="button"
                                                    data-edit-candidate
                                                    data-action="{{ route('admin.candidates.update', $candidate['id']) }}"
                                                    data-name="{{ $candidate['name'] }}"
                                                    data-bio="{{ $candidate['bio'] }}"
                                                    data-theme="{{ $candidate['theme'] }}"
                                                    class="cursor-pointer text-auth-brand hover:underline"
                                                >
                                                    Edit
                                                </button>
                                                <form method="POST" action="{{ route('admin.candidates.destroy', $candidate['id']) }}" onsubmit="return confirm('Hapus kandidat ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="cursor-pointer text-[#B91C1C] hover:underline">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-auth-brand">Edit</span>
                                                <span class="text-[#B91C1C]">Hapus</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="rounded-2xl bg-auth-bg p-6 text-center text-xs text-[#64748B]">
                                    Belum ada kandidat pada event ini. Klik "+ Tambah kandidat" untuk menambahkan.
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    <p class="mt-5 text-[11px] text-[#64748B]">
                        Perubahan kandidat langsung berlaku pada event ini.
                    </p>
                </section>
            </section>
        @endif

        <section id="paket-telkomsel" class="mt-6 rounded-[22px] bg-white p-7" aria-labelledby="admin-packages-heading">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 id="admin-packages-heading" class="text-[19px] font-extrabold text-[#0F172A]">Pengaturan paket &amp; bonus suara</h2>

                <button
                    type="button"
                    data-modal-open="modal-create-package"
                    class="inline-flex h-[40px] min-w-[152px] cursor-pointer items-center justify-center rounded-xl bg-auth-brand px-5 text-xs font-bold text-white transition hover:bg-[#5E41B5]"
                >
                    + Tambah paket
                </button>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[780px] border-collapse text-left">
                    <thead>
                        <tr class="bg-auth-bg text-[10.5px] font-bold tracking-wider text-[#64748B] uppercase">
                            <th scope="col" class="rounded-l-xl px-4 py-3">Paket Data</th>
                            <th scope="col" class="px-4 py-3">Masa Aktif</th>
                            <th scope="col" class="px-4 py-3">Harga</th>
                            <th scope="col" class="px-4 py-3">Suara / Unit</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="rounded-r-xl px-4 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EAE7DE]">
                        @foreach ($packages as $package)
                            <tr>
                                <td class="px-4 py-4.5 text-[13.5px] font-extrabold text-[#0F172A]">
                                    {{ $package['name'] }}
                                </td>

                                <td class="px-4 py-4.5 text-xs text-[#64748B]">
                                    {{ $package['duration'] }}
                                </td>

                                <td class="px-4 py-4.5 text-[13.5px] font-bold text-[#0F172A]">
                                    Rp{{ number_format($package['price'], 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4.5">
                                    <span class="inline-flex h-[30px] w-[108px] items-center rounded-lg bg-auth-panel px-3 text-xs font-bold text-auth-brand">
                                        +{{ $package['bonus'] }} suara
                                    </span>
                                </td>

                                <td class="px-4 py-4.5">
                                    <span class="inline-flex h-[30px] w-[96px] items-center rounded-lg bg-[#ECFDF5] px-3 text-xs font-bold text-[#15803D]">
                                        {{ $package['status'] }}
                                    </span>
                                </td>

                                <td class="px-4 py-4.5">
                                    <div class="flex items-center gap-3 text-xs">
                                        @if (isset($package['id']))
                                            <button
                                                type="button"
                                                data-edit-package
                                                data-action="{{ route('admin.packages.update', $package['id']) }}"
                                                data-gb="{{ $package['gb'] ?? 25 }}"
                                                data-duration="{{ $package['duration'] }}"
                                                data-price="{{ $package['price'] }}"
                                                data-bonus="{{ $package['bonus'] }}"
                                                data-active="{{ ($package['is_active'] ?? true) ? '1' : '0' }}"
                                                class="cursor-pointer font-bold text-auth-brand hover:underline"
                                            >
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('admin.packages.destroy', $package['id']) }}" onsubmit="return confirm('Hapus paket ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cursor-pointer font-semibold text-[#64748B] hover:text-[#B91C1C]">Hapus</button>
                                            </form>
                                        @else
                                            <span class="font-bold text-auth-brand">Edit</span>
                                            <span class="font-semibold text-[#64748B]">Hapus</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="mt-4 text-[11px] text-[#64748B]">
                Contoh konfigurasi paket untuk kebutuhan desain.
            </p>
        </section>

        {{-- Modal Buat Event --}}
        <div id="modal-create-event" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F172A]/40 p-4">
            <div class="w-full max-w-md rounded-[22px] bg-white p-6 shadow-xl">
                <h3 class="text-lg font-extrabold text-[#0F172A]">Buat event baru</h3>
                <form method="POST" action="{{ route('admin.events.store') }}" class="mt-4 grid gap-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A]">Nama event</label>
                        <input name="title" type="text" required placeholder="Contoh: Creator Awards 2026" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A]">Deskripsi</label>
                        <textarea name="description" rows="2" required placeholder="Deskripsi singkat event" class="mt-1 w-full rounded-xl bg-auth-bg p-3 text-xs text-[#0F172A]"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Periode</label>
                            <input name="date_label" type="text" required value="1–15 Des 2026" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Status</label>
                            <select name="status" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3 text-xs font-bold text-[#0F172A]">
                                <option value="Berlangsung">Berlangsung</option>
                                <option value="Draft">Draft</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-2 flex justify-end gap-2">
                        <button type="button" data-modal-close class="h-[40px] cursor-pointer rounded-xl bg-auth-bg px-4 text-xs font-bold text-[#0F172A]">Batal</button>
                        <button type="submit" class="h-[40px] cursor-pointer rounded-xl bg-auth-brand px-5 text-xs font-bold text-white">Simpan event</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Tambah Kandidat --}}
        @if ($selectedEvent !== null && isset($selectedEvent['model_id']))
            <div id="modal-create-candidate" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F172A]/40 p-4">
                <div class="w-full max-w-md rounded-[22px] bg-white p-6 shadow-xl">
                    <h3 class="text-lg font-extrabold text-[#0F172A]">Tambah kandidat baru</h3>
                    <form method="POST" action="{{ route('admin.candidates.store', $selectedEvent['model_id']) }}" class="mt-4 grid gap-3.5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Nama kandidat</label>
                            <input name="name" type="text" required placeholder="Masukkan nama kandidat" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Bio singkat</label>
                            <input name="bio" type="text" placeholder="Deskripsi singkat kandidat" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Tema warna</label>
                            <select name="theme" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3 text-xs font-bold text-[#0F172A]">
                                <option value="lavender">Lavender</option>
                                <option value="peach">Peach</option>
                                <option value="lime">Lime</option>
                            </select>
                        </div>
                        <div class="mt-2 flex justify-end gap-2">
                            <button type="button" data-modal-close class="h-[40px] cursor-pointer rounded-xl bg-auth-bg px-4 text-xs font-bold text-[#0F172A]">Batal</button>
                            <button type="submit" class="h-[40px] cursor-pointer rounded-xl bg-auth-brand px-5 text-xs font-bold text-white">Tambah kandidat</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Modal Edit Kandidat --}}
        <div id="modal-edit-candidate" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F172A]/40 p-4">
            <div class="w-full max-w-md rounded-[22px] bg-white p-6 shadow-xl">
                <h3 class="text-lg font-extrabold text-[#0F172A]">Edit kandidat</h3>
                <form method="POST" action="" data-edit-candidate-form class="mt-4 grid gap-3.5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A]">Nama kandidat</label>
                        <input name="name" type="text" required data-edit-candidate-name class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A]">Bio singkat</label>
                        <input name="bio" type="text" data-edit-candidate-bio class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A]">Tema warna</label>
                        <select name="theme" data-edit-candidate-theme class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3 text-xs font-bold text-[#0F172A]">
                            <option value="lavender">Lavender</option>
                            <option value="peach">Peach</option>
                            <option value="lime">Lime</option>
                        </select>
                    </div>
                    <div class="mt-2 flex justify-end gap-2">
                        <button type="button" data-modal-close class="h-[40px] cursor-pointer rounded-xl bg-auth-bg px-4 text-xs font-bold text-[#0F172A]">Batal</button>
                        <button type="submit" class="h-[40px] cursor-pointer rounded-xl bg-auth-brand px-5 text-xs font-bold text-white">Simpan kandidat</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Tambah Paket --}}
        <div id="modal-create-package" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F172A]/40 p-4">
            <div class="w-full max-w-md rounded-[22px] bg-white p-6 shadow-xl">
                <h3 class="text-lg font-extrabold text-[#0F172A]">Tambah paket Telkomsel</h3>
                <form method="POST" action="{{ route('admin.packages.store') }}" class="mt-4 grid gap-3.5">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Kuota (GB)</label>
                            <input name="gb" type="number" min="1" required placeholder="75" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Masa aktif</label>
                            <input name="duration" type="text" required value="30 hari" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Harga (Rp)</label>
                            <input name="price" type="number" min="1000" required placeholder="125000" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Bonus suara</label>
                            <input name="bonus_votes" type="number" min="1" required placeholder="120" class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                    </div>
                    <input type="hidden" name="is_active" value="1">
                    <div class="mt-2 flex justify-end gap-2">
                        <button type="button" data-modal-close class="h-[40px] cursor-pointer rounded-xl bg-auth-bg px-4 text-xs font-bold text-[#0F172A]">Batal</button>
                        <button type="submit" class="h-[40px] cursor-pointer rounded-xl bg-auth-brand px-5 text-xs font-bold text-white">Simpan paket</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Paket --}}
        <div id="modal-edit-package" data-modal class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F172A]/40 p-4">
            <div class="w-full max-w-md rounded-[22px] bg-white p-6 shadow-xl">
                <h3 class="text-lg font-extrabold text-[#0F172A]">Edit paket Telkomsel</h3>
                <form method="POST" action="" data-edit-package-form class="mt-4 grid gap-3.5">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Kuota (GB)</label>
                            <input name="gb" type="number" min="1" required data-edit-package-gb class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Masa aktif</label>
                            <input name="duration" type="text" required data-edit-package-duration class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Harga (Rp)</label>
                            <input name="price" type="number" min="1000" required data-edit-package-price class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#0F172A]">Bonus suara</label>
                            <input name="bonus_votes" type="number" min="1" required data-edit-package-bonus class="mt-1 h-[42px] w-full rounded-xl bg-auth-bg px-3.5 text-xs text-[#0F172A]">
                        </div>
                    </div>
                    <input type="hidden" name="is_active" value="1">
                    <div class="mt-2 flex justify-end gap-2">
                        <button type="button" data-modal-close class="h-[40px] cursor-pointer rounded-xl bg-auth-bg px-4 text-xs font-bold text-[#0F172A]">Batal</button>
                        <button type="submit" class="h-[40px] cursor-pointer rounded-xl bg-auth-brand px-5 text-xs font-bold text-white">Simpan paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin.layout>
