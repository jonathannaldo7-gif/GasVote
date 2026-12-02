@props(['user', 'initialCandidate'])

@php
    $firstNumber = $initialCandidate['number'] ?? '01';
    $defaultVote = min(25, max(1, (int) $user['balance']));
    $remainingBalance = max(0, (int) $user['balance'] - $defaultVote);
@endphp

<aside class="rounded-[24px] bg-white p-7" data-vote-panel data-max-votes="{{ $user['balance'] }}" data-selected-candidate-id="{{ $initialCandidate['id'] ?? '' }}" data-selected-candidate-number="{{ $firstNumber }}">
    <h2 class="text-[21px] font-extrabold text-[#0F172A]">Beri dukunganmu</h2>

    <div class="mt-5 flex items-center justify-between rounded-2xl bg-auth-panel px-4 py-3.5">
        <div>
            <p class="text-[11px] font-medium text-[#64748B]">Saldo aktif</p>
            <p class="mt-1 text-[16px] font-extrabold text-auth-brand"><span data-vote-balance>{{ $user['balance'] }}</span> suara</p>
        </div>
        <a href="{{ route('packages.index') }}" class="text-xs font-bold text-auth-brand hover:underline">Beli kuota</a>
    </div>

    <div class="mt-5">
        <p class="text-[11px] text-[#64748B]">Pilihanmu</p>
        <p class="mt-1.5 text-[14.5px] font-extrabold text-[#0F172A]" data-selected-candidate-label>
            {{ $firstNumber }} · {{ $initialCandidate['name'] }}
        </p>
    </div>

    <div class="mt-5">
        <p class="text-xs font-extrabold text-[#0F172A]">Jumlah suara</p>
        <div class="mt-2.5 flex h-[50px] items-center justify-between rounded-xl bg-auth-bg px-5">
            <button type="button" data-vote-minus aria-label="Kurangi jumlah suara" class="grid size-8 place-items-center rounded-lg text-lg font-extrabold text-[#0F172A] hover:bg-auth-panel">−</button>
            <span data-vote-amount class="text-[20px] font-extrabold text-[#0F172A]">{{ $defaultVote }}</span>
            <button type="button" data-vote-plus aria-label="Tambah jumlah suara" class="grid size-8 place-items-center rounded-lg text-lg font-extrabold text-[#0F172A] hover:bg-auth-panel">+</button>
        </div>
        <p class="mt-2.5 text-[11px] text-[#64748B]">Min. 1 · Maks. {{ $user['balance'] }} suara</p>
    </div>

    <div class="mt-4 flex items-center justify-between text-xs">
        <span class="text-[#64748B]">Sisa saldo setelah voting</span>
        <span class="font-extrabold text-[#0F172A]"><span data-remaining-balance>{{ $remainingBalance }}</span> suara</span>
    </div>

    <button type="button" data-vote-submit class="mt-5 inline-flex h-[46px] w-full items-center justify-center gap-2 rounded-xl bg-auth-brand px-4 text-xs font-bold text-white shadow-[0_6px_16px_-4px_rgba(112,80,206,0.45)] transition hover:bg-auth-brand/90">
        <span data-vote-submit-label>Konfirmasi &amp; kirim {{ $defaultVote }} suara</span>
        <x-icon-arrow class="size-2.5" />
    </button>

    <p class="mt-3 hidden rounded-xl bg-auth-panel px-3.5 py-2.5 text-xs font-semibold text-auth-brand" role="status" data-vote-notice></p>

    <p class="mt-3.5 text-[10.5px] text-[#64748B]">Suara yang dikirim tidak dapat dibatalkan.</p>
</aside>
