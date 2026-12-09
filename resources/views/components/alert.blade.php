@props(['type' => 'info'])
@php
$classes = match($type) {
    'success' => 'border-[#BFD8C4] bg-[#F1F7F2] text-[#22613F]',
    'warning' => 'border-[#E7D79B] bg-[#FFF9E7] text-[#715618]',
    'danger' => 'border-[#E4BBB4] bg-[#FFF6F4] text-[#8E4036]',
    default => 'border-rentspace-line bg-white text-rentspace-ink',
};
@endphp
<div role="alert" {{ $attributes->merge(['class' => 'rounded-lg border px-4 py-3 text-sm '.$classes]) }}>{{ $slot }}</div>
