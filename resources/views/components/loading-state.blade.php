@props(['label' => 'Loading'])
<div {{ $attributes->merge(['class' => 'flex items-center gap-3 text-sm text-rentspace-muted']) }} role="status" aria-live="polite">
    <span class="size-4 animate-spin rounded-full border-2 border-rentspace-line border-t-rentspace-green" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</div>
