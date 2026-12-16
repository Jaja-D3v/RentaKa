@props(['theme' => 'light', 'icon' => false, 'compact' => false])

@php
    $asset = $icon
        ? 'images/brand/rentspace-icon.svg'
        : ($compact
            ? 'images/brand/rentspace-logo-navbar.svg'
            : 'images/brand/rentspace-logo-'.($theme === 'dark' ? 'dark' : 'light').'.svg');
@endphp

<img src="{{ asset($asset) }}" alt="RentSpace" {{ $attributes }}>
