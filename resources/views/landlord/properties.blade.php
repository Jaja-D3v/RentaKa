@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Portfolio" title="Properties" description="Create properties, add units, and keep your rental inventory organized.">
    <x-slot:actions>
        <a href="#add-property" class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-rentspace-green px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#124936]"><i data-lucide="plus" aria-hidden="true"></i>Add property</a>
    </x-slot:actions>
</x-page-header>

<div class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
    <x-card id="add-property" class="h-fit p-5 rentspace-enter">
        <div class="mb-5 flex items-center gap-3">
            <div class="grid size-10 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="building-2" aria-hidden="true"></i></div>
            <div><h2 class="font-semibold">Add a property</h2><p class="mt-1 text-sm text-rentspace-muted">Create a workspace property</p></div>
        </div>
        <form class="grid gap-4" method="post" action="{{ route('landlord.properties') }}">
            @csrf
            <x-input label="Property name" name="name" value="{{ old('name') }}" required />
            <input type="hidden" name="address" value="{{ old('address') }}" data-map-address>
            <input type="hidden" name="city" value="{{ old('city') }}" data-map-city>
            <input type="hidden" name="latitude" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" value="{{ old('longitude') }}">
            <input type="hidden" name="location_confirmed" value="0" data-location-confirmed>
            <div class="grid gap-3 rounded-xl border border-rentspace-line bg-rentspace-paper/45 p-3" data-location-picker data-reverse-url="{{ route('landlord.mapping.reverse') }}" data-tile-url="{{ config('services.mapping.tile_url') }}" data-attribution="{{ config('services.mapping.tile_attribution') }}">
                <div class="flex items-start justify-between gap-3"><div><p class="text-sm font-semibold">Apartment location</p><p class="mt-1 text-xs text-rentspace-muted">Place the pin at the building or entrance, then confirm it. An address is detected automatically when available.</p></div><span class="text-xs font-semibold text-rentspace-green" data-location-state>Not confirmed</span></div>
                <div class="h-72 w-full rounded-lg border border-rentspace-line" data-location-picker-map aria-label="Interactive apartment location picker"></div>
                <div class="flex flex-wrap gap-2"><button type="button" data-use-current-location class="rounded-lg border border-rentspace-line bg-white px-3 py-2 text-sm font-semibold">Use my current location</button><button type="button" data-reset-location class="rounded-lg border border-rentspace-line bg-white px-3 py-2 text-sm font-semibold">Reset location</button><button type="button" data-confirm-location class="rounded-lg bg-rentspace-green px-3 py-2 text-sm font-semibold text-white">Confirm location</button></div>
                <p class="text-sm text-rentspace-muted" data-location-status aria-live="polite">Click the map to place a pin. Current location is optional.</p><p class="text-xs text-rentspace-muted" data-location-preview>No location selected.</p>
                <details><summary class="cursor-pointer text-sm font-semibold text-rentspace-green">Keyboard alternative: enter coordinates</summary><div class="mt-2 grid grid-cols-2 gap-2"><label class="text-xs">Latitude<input type="number" step="0.0000001" min="-90" max="90" data-manual-lat class="mt-1 w-full rounded border p-2"></label><label class="text-xs">Longitude<input type="number" step="0.0000001" min="-180" max="180" data-manual-lng class="mt-1 w-full rounded border p-2"></label></div></details>
            </div>
            <label class="grid gap-2 text-sm font-semibold" for="description"><span>Description</span><textarea id="description" name="description" rows="3" maxlength="2000" class="w-full rounded-lg border border-rentspace-line px-3 py-2 font-normal">{{ old('description') }}</textarea></label>
            @if($errors->any())<x-alert type="danger">Review the highlighted form values.</x-alert>@endif
            <x-button type="submit">Create property</x-button>
        </form>
    </x-card>

    <section class="grid gap-4" aria-label="Property list">
        @forelse($properties as $property)
            <x-card class="overflow-hidden rentspace-enter">
                <div class="flex flex-col gap-4 border-b border-rentspace-line p-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex min-w-0 gap-3">
                        <div class="grid size-11 shrink-0 place-items-center rounded-lg bg-rentspace-paper text-rentspace-green"><i data-lucide="building-2" aria-hidden="true"></i></div>
                        <div class="min-w-0"><h2 class="truncate font-semibold">{{ $property->name }}</h2><p class="mt-1 text-sm text-rentspace-muted">{{ $property->address }}, {{ $property->city }}</p></div>
                    </div>
                    <x-status-badge>{{ $property->units_count }} {{ \Illuminate\Support\Str::plural('unit', $property->units_count) }}</x-status-badge>
                </div>
                <form class="grid gap-3 p-5 sm:grid-cols-[minmax(120px,1fr)_minmax(140px,.8fr)_minmax(100px,.5fr)_auto] sm:items-end" method="post" action="{{ url('/landlord/properties/'.$property->id.'/units') }}">
                    @csrf
                    <x-input label="Unit code" name="unit_code" required />
                    <x-input label="Monthly rent" name="monthly_rent" type="number" step="0.01" required />
                    <x-input label="Bedrooms" name="bedrooms" type="number" min="0" max="20" />
                    <x-button type="submit" variant="secondary"><i data-lucide="plus" aria-hidden="true"></i><span>Add unit</span></x-button>
                </form>
            </x-card>
        @empty
            <x-card><x-empty-state title="No properties yet" description="Create your first property to begin managing units." /></x-card>
        @endforelse
        @if($properties->hasPages())<div class="mt-2">{{ $properties->links() }}</div>@endif
    </section>
</div>
@endsection
