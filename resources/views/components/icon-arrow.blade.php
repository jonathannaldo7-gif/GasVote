@props(['class' => 'size-[9px]'])

<svg {{ $attributes->merge(['class' => $class, 'viewBox' => '0 0 12 12', 'fill' => 'none', 'aria-hidden' => 'true']) }}>
    <path d="M3 9l6-6M3.5 3H9v5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
