@props(['label' => 'More actions'])
<details {{ $attributes->merge(['class' => 'relative']) }}>
    <summary class="flex min-h-10 cursor-pointer list-none items-center gap-2 rounded-lg border border-rentspace-line px-3 py-2 text-sm font-semibold text-rentspace-ink">
        {{ $label }}
        <i data-lucide="chevron-down" class="size-4" aria-hidden="true"></i>
    </summary>
    <div class="absolute right-0 z-20 mt-2 min-w-44 rounded-lg border border-rentspace-line bg-white p-1 shadow-rentspace-card">
        {{ $slot }}
    </div>
</details>
