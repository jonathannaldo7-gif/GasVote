@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'autocomplete' => null, 'minlength' => null, 'match' => null, 'password' => false])

<div class="grid gap-[9px]">
    <label for="{{ $name }}" class="text-[13px] leading-[18px] font-bold text-[#0F172A]">{{ $label }}</label>

    <div class="relative">
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $password ? '' : old($name) }}"
            placeholder="{{ $placeholder }}"
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($minlength) minlength="{{ $minlength }}" @endif
            @if ($match) data-match="{{ $match }}" @endif
            required
            aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
            aria-describedby="{{ $name }}-error"
            class="h-[48px] w-full rounded-xl border border-auth-border bg-white px-4 text-[13.5px] text-[#0F172A] placeholder:text-[#64748B] focus:border-auth-brand focus:outline-2 focus:outline-auth-brand/30 aria-[invalid=true]:border-red-400 {{ $password ? 'pr-12' : '' }}"
        >

        @if ($password)
            <button type="button" data-toggle-password aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute top-1/2 right-4 grid size-6 -translate-y-1/2 place-items-center text-[#64748B] hover:text-auth-brand">
                <svg data-icon-show viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3.5" fill="currentColor" stroke="none"/></svg>
                <svg data-icon-hide viewBox="0 0 24 24" class="hidden size-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
            </button>
        @endif
    </div>

    <p id="{{ $name }}-error" @class(['text-xs text-red-500', 'hidden' => ! $errors->has($name)]) role="alert" data-field-error>{{ $errors->first($name) }}</p>
</div>
