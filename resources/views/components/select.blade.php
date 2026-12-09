@props(['label', 'name'])
<label class="grid gap-2 text-sm font-semibold text-rentspace-ink" for="{{ $name }}">
    <span>{{ $label }}</span>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'min-h-11 w-full rounded-lg border border-rentspace-line bg-white px-3 py-2 text-rentspace-ink focus:border-rentspace-green']) }}>
        {{ $slot }}
    </select>
</label>
