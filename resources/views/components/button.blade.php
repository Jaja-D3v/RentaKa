@props(['variant' => 'primary', 'type' => 'button'])
@php
$classes = match($variant) {
    'secondary' => 'border border-rentspace-line bg-white text-rentspace-ink hover:bg-rentspace-paper',
    'ghost' => 'text-rentspace-green hover:bg-rentspace-lime/40',
    default => 'bg-rentspace-green text-white hover:bg-[#124936]',
};
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex min-h-10 items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition duration-200 '.$classes]) }}>
    {{ $slot }}
</button>
