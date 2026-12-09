@props(['tone' => 'neutral'])
@php
$classes = match($tone) {
    'success' => 'bg-[#E8F3EA] text-[#22613F]',
    'warning' => 'bg-[#FFF4CE] text-[#7A5A10]',
    'danger' => 'bg-[#FBEAE7] text-[#9A3E32]',
    default => 'bg-rentspace-paper text-rentspace-muted',
};
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold '.$classes]) }}>{{ $slot }}</span>
