@props(['candidate', 'index' => 0, 'selected' => false])

@php
    $number = $candidate['number'] ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
    $theme = $candidate['theme'] ?? ['lavender', 'peach', 'lime'][$index % 3];
    $portraitBg = [
        'lavender' => 'bg-[#E0D1F2]',
        'peach' => 'bg-[#FBD7B7]',
        'lime' => 'bg-[#DFEB99]',
    ][$theme] ?? 'bg-[#E0D1F2]';
    $image = $candidate['image'] ?? ['images/candidate-nara.png', 'images/candidate-bima.png', 'images/candidate-citra.png'][$index % 3];
    $bio = $candidate['bio'] ?? 'Kandidat unggulan di event ini.';
@endphp

<article
    data-candidate-card
    data-candidate-id="{{ $candidate['id'] ?? '' }}"
    data-number="{{ $number }}"
    data-name="{{ $candidate['name'] }}"
    @class([
        'flex cursor-pointer flex-col rounded-[22px] border-[1.5px] bg-white p-3 transition',
        'border-[#6F52D1]' => $selected,
        'border-transparent hover:border-[#6F52D1]/40' => ! $selected,
    ])
>
    <div class="relative aspect-[166/134] w-full overflow-hidden rounded-2xl {{ $portraitBg }}">
        <span class="absolute top-2.5 left-2.5 z-10 inline-flex h-[26px] min-w-[38px] items-center justify-center rounded-xl bg-white px-2.5 text-[11px] font-bold text-[#64748B]">
            {{ $number }}
        </span>
        <img src="{{ asset($image) }}" alt="{{ $candidate['name'] }}" class="h-full w-full object-cover object-top" width="498" height="402">
    </div>

    <div class="flex flex-1 flex-col px-1.5 pt-4 pb-1">
        <h3 class="text-[17px] font-extrabold text-[#0F172A]">{{ $candidate['name'] }}</h3>
        <p class="mt-2.5 text-xs leading-[18px] text-[#64748B]">{{ $bio }}</p>

        <div class="mt-auto pt-5">
            <span data-selected-badge @class([
                'flex h-[40px] w-full items-center gap-1.5 rounded-xl bg-auth-panel px-4 text-xs font-bold text-auth-brand',
                'hidden' => ! $selected,
            ])>
                <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 8.5l3 3 6-6"/></svg>
                Kandidat pilihanmu
            </span>

            <button
                type="button"
                data-select-button
                @class([
                    'flex h-[40px] w-full items-center gap-1.5 rounded-xl bg-auth-bg px-4 text-xs font-extrabold text-[#0F172A] transition hover:bg-auth-panel hover:text-auth-brand',
                    'hidden' => $selected,
                ])
            >
                Pilih kandidat
                <x-icon-arrow class="size-2.5" />
            </button>
        </div>
    </div>
</article>
