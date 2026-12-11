@props(['label', 'value', 'icon' => null, 'detail' => null])
<x-card class="rs-stat-card p-5 rentspace-enter">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-rentspace-muted">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-rentspace-ink sm:text-[28px]">{{ $value }}</p>
            @if($detail)<p class="mt-2 text-xs text-rentspace-muted">{{ $detail }}</p>@endif
        </div>
        @if($icon)<div class="rs-stat-card-icon grid size-10 shrink-0 place-items-center rounded-lg text-rentspace-green"><i data-lucide="{{ $icon }}" aria-hidden="true"></i></div>@endif
    </div>
</x-card>
