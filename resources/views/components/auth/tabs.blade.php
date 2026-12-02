@props(['active' => 'login'])

@php
    $tabs = [
        'login' => [
            'label' => 'Login',
            'url' => route('login'),
            'title' => 'Masuk — GasVote',
            'heading' => 'Gas masuk lagi!',
            'subtitle' => 'Kuota lancar, dukungan terus berjalan.',
        ],
        'register' => [
            'label' => 'Register',
            'url' => route('register'),
            'title' => 'Daftar — GasVote',
            'heading' => 'Mulai dukunganmu.',
            'subtitle' => 'Satu akun, banyak cara mendukung jagoanmu.',
        ],
    ];
@endphp

<div class="mt-[26px] flex h-12 gap-1 rounded-xl bg-auth-panel p-1" role="tablist" aria-label="Masuk atau daftar">
    @foreach ($tabs as $key => $tab)
        <button
            type="button"
            role="tab"
            id="tab-{{ $key }}"
            data-auth-tab="{{ $key }}"
            data-url="{{ $tab['url'] }}"
            data-title="{{ $tab['title'] }}"
            data-heading="{{ $tab['heading'] }}"
            data-subtitle="{{ $tab['subtitle'] }}"
            aria-controls="panel-{{ $key }}"
            aria-selected="{{ $active === $key ? 'true' : 'false' }}"
            @class([
                'flex-1 rounded-lg text-xs font-bold transition',
                'bg-white text-auth-brand shadow-xs' => $active === $key,
                'text-[#64748B] hover:text-auth-brand' => $active !== $key,
            ])
        >{{ $tab['label'] }}</button>
    @endforeach
</div>
