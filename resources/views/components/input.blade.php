@props(['label', 'name', 'type' => 'text'])
<label class="grid gap-2 text-sm font-semibold text-rentspace-ink" for="{{ $name }}">
    <span>{{ $label }}</span>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" {{ $attributes->merge(['class' => 'min-h-11 w-full rounded-lg border border-rentspace-line bg-white px-3 py-2 text-rentspace-ink placeholder:text-rentspace-muted/70 transition hover:border-rentspace-muted focus:border-rentspace-green']) }}>
</label>
