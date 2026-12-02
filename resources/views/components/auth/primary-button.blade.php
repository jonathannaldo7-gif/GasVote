@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-xl bg-auth-brand text-sm font-bold text-white shadow-[0_8px_20px_-6px_rgba(112,80,206,0.45)] transition hover:bg-auth-brand/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-auth-brand']) }}>
    {{ $slot }}
    <x-icon-arrow class="size-3" />
</button>
