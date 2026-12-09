@props(['property', 'height' => 'h-72', 'editable' => false])
@if(!is_null($property->latitude) && !is_null($property->longitude))
<div
    data-rentspace-map
    data-editable="{{ $editable ? 'true' : 'false' }}"
    data-latitude="{{ $property->latitude }}"
    data-longitude="{{ $property->longitude }}"
    data-tile-url="{{ config('services.mapping.tile_url') }}"
    data-attribution="{{ config('services.mapping.tile_attribution') }}"
    {{ $attributes->merge(['class' => 'w-full rounded-xl border border-rentspace-line '.$height]) }}
    aria-label="Map showing {{ $property->name }}"
></div>
@elseif($editable)
<div
    data-rentspace-map
    data-editable="true"
    data-latitude="14.5995"
    data-longitude="120.9842"
    data-tile-url="{{ config('services.mapping.tile_url') }}"
    data-attribution="{{ config('services.mapping.tile_attribution') }}"
    {{ $attributes->merge(['class' => 'w-full rounded-xl border border-rentspace-line '.$height]) }}
    aria-label="Choose a map location for {{ $property->name }}"
></div>
@else
<div {{ $attributes->merge(['class' => 'grid '.$height.' place-items-center rounded-xl border border-rentspace-line bg-rentspace-paper text-center']) }}>
    <div><i data-lucide="building-2" class="mx-auto text-rentspace-muted" aria-hidden="true"></i><p class="mt-2 text-sm text-rentspace-muted">No verified location selected</p></div>
</div>
@endif
