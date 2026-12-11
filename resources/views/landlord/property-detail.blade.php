@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Portfolio" title="{{ $property->name }}" description="{{ $property->address }}, {{ $property->city }}">
    <x-slot:breadcrumbs><a href="{{ route('landlord.properties') }}">Properties</a><i data-lucide="chevron-right" class="size-3" aria-hidden="true"></i><span>{{ $property->name }}</span></x-slot:breadcrumbs>
    <x-slot:actions><x-status-badge :tone="$property->status === 'active' ? 'success' : 'neutral'">{{ ucfirst($property->status) }}</x-status-badge></x-slot:actions>
</x-page-header>
<section class="grid gap-4 sm:grid-cols-3">
    <x-stat-card label="Units" value="{{ $property->units->count() }}" icon="building-2" />
    <x-stat-card label="Available" value="{{ $property->units->where('availability_status','available')->count() }}" icon="door-open" />
    <x-stat-card label="Occupied" value="{{ $property->units->where('availability_status','occupied')->count() }}" icon="users" />
</section>
<section class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
    <x-card class="overflow-hidden">
        <div class="border-b border-rentspace-line px-5 py-4"><h2 class="font-semibold">Units</h2></div>
        @forelse($property->units as $unit)
            <div class="flex items-center gap-4 border-b border-rentspace-line px-5 py-4 last:border-0">
                <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="door-open" aria-hidden="true"></i></div>
                <div class="min-w-0 flex-1"><p class="font-semibold">{{ $unit->unit_code }}</p><p class="mt-1 text-sm text-rentspace-muted">{{ $unit->bedrooms }} bedrooms · ₱{{ number_format($unit->monthly_rent_centavos/100,2) }}/month</p></div>
                <x-status-badge :tone="$unit->availability_status === 'available' ? 'success' : 'warning'">{{ ucfirst($unit->availability_status) }}</x-status-badge>
            </div>
            <div class="border-b border-rentspace-line px-5 pb-5 pt-1 last:border-0">
                <section class="rounded-xl border border-dashed border-rentspace-green/35 bg-rentspace-paper/70 p-4" aria-labelledby="unit-{{ $unit->id }}-photos">
                    <div class="flex flex-wrap items-start justify-between gap-2"><div><h3 id="unit-{{ $unit->id }}-photos" class="font-semibold">Photos</h3><p class="mt-1 text-sm text-rentspace-muted">JPEG, PNG, or WebP up to 15 MB. Add up to 10 photos.</p></div><span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-rentspace-muted">{{ $unit->images->count() }}/10</span></div>
                    <form method="post" action="{{ route('landlord.units.images.store', $unit) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] sm:items-end" data-image-uploader>
                        @csrf
                        <label class="grid gap-1 text-sm font-semibold"><span>Apartment photos</span><input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required class="rounded-lg border border-rentspace-line bg-white px-2 py-2 text-sm"></label>
                        <label class="grid gap-1 text-sm font-semibold"><span>Alt text <span class="font-normal text-rentspace-muted">(optional)</span></span><input name="alt_text" maxlength="180" class="min-h-11 rounded-lg border border-rentspace-line bg-white px-3 py-2 text-sm"></label>
                        <x-button type="submit" variant="secondary" class="min-h-11" data-image-upload-button>Upload photos</x-button>
                        @error('image')<x-alert type="danger" class="sm:col-span-3">{{ $message }}</x-alert>@enderror
                        @error('images')<x-alert type="danger" class="sm:col-span-3">{{ $message }}</x-alert>@enderror
                        @if($errors->has('images.*'))<x-alert type="danger" class="sm:col-span-3">{{ collect($errors->get('images.*'))->flatten()->first() }}</x-alert>@endif
                        <p class="min-h-5 text-sm text-rentspace-muted sm:col-span-3" data-image-status aria-live="polite">Choose photos to preview them before upload.</p>
                        <div class="hidden flex-wrap gap-3 sm:col-span-3" data-image-preview aria-live="polite"></div>
                    </form>
                </section>
                @if($unit->images->isNotEmpty())
                    <section class="mt-5" aria-label="Uploaded photos"><div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">@foreach($unit->images as $image)
                        <figure class="overflow-hidden rounded-xl border border-rentspace-line bg-white shadow-sm"><div class="relative aspect-[4/3] bg-rentspace-paper"><img class="h-full w-full object-cover" src="{{ route('media.apartments.show', $image) }}" alt="{{ $image->alt_text ?: 'Apartment image' }}">@if($image->is_primary)<span class="absolute left-2 top-2 rounded-full bg-rentspace-green px-2 py-1 text-xs font-semibold text-white">Cover photo</span>@endif</div><figcaption class="space-y-2 p-3"><p class="truncate text-xs text-rentspace-muted">{{ $image->alt_text ?: 'No alt text' }}</p><div class="flex items-center justify-between gap-2"><form method="post" action="{{ route('landlord.units.images.primary',[$unit,$image]) }}">@csrf @method('PATCH')<button type="submit" class="text-xs font-semibold text-rentspace-green disabled:text-rentspace-muted" @disabled($image->is_primary)>{{ $image->is_primary ? 'Current cover' : 'Set as cover' }}</button></form><form method="post" action="{{ route('landlord.units.images.destroy',[$unit,$image]) }}" onsubmit="return confirm('Delete this apartment image?')">@csrf @method('DELETE')<button type="submit" class="text-xs font-semibold text-red-700">Delete</button></form></div></figcaption></figure>
                    @endforeach</div></section>
                @endif
            </div>
        @empty
            <x-empty-state title="No units" description="Add units from the Properties page." />
        @endforelse
    </x-card>
    <x-card class="h-fit p-5">
        <h2 class="font-semibold">Property details</h2>
        <div class="mt-4">
            <x-property-map :property="$property" height="h-56" editable="true" />
        </div>
        <form method="post" action="{{ route('landlord.properties.location', $property) }}" class="mt-4 grid gap-3" data-location-form>
            @csrf
            @method('PATCH')
            <label class="grid gap-2 text-sm font-semibold" for="map-address-search">
                <span>Search address</span>
                <input id="map-address-search" name="query" type="text" value="{{ $property->address }}, {{ $property->city }}" maxlength="255" class="min-h-11 w-full rounded-lg border border-rentspace-line bg-white px-3 py-2 text-rentspace-ink">
            </label>
            <button type="button" data-geocode-button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-rentspace-line bg-white px-4 py-2 text-sm font-semibold text-rentspace-ink transition hover:bg-rentspace-paper">
                <i data-lucide="building-2" aria-hidden="true"></i>
                Search address
            </button>
            <select data-geocode-results class="hidden rounded-lg border border-rentspace-line bg-white px-3 py-2 text-sm" aria-label="Choose geocoded location"></select>
            <p data-geocode-status class="min-h-5 text-sm text-rentspace-muted" aria-live="polite"></p>
            <dl class="grid grid-cols-2 gap-2 rounded-lg border border-rentspace-line bg-rentspace-paper/60 p-3 text-xs">
                <div><dt class="text-rentspace-muted">Latitude</dt><dd data-latitude-display class="mt-1 font-mono font-semibold">{{ $property->latitude ?? 'Not set' }}</dd></div>
                <div><dt class="text-rentspace-muted">Longitude</dt><dd data-longitude-display class="mt-1 font-mono font-semibold">{{ $property->longitude ?? 'Not set' }}</dd></div>
            </dl>
            <input type="hidden" name="latitude" value="{{ $property->latitude }}">
            <input type="hidden" name="longitude" value="{{ $property->longitude }}">
            <x-button type="submit" class="min-h-11">Save location</x-button>
        </form>
        <dl class="mt-4 divide-y divide-rentspace-line border-y border-rentspace-line text-sm">
            <div class="flex justify-between gap-4 py-3"><dt class="text-rentspace-muted">Address</dt><dd class="text-right font-semibold">{{ $property->address }}</dd></div>
            <div class="flex justify-between py-3"><dt class="text-rentspace-muted">City</dt><dd class="font-semibold">{{ $property->city }}</dd></div>
            <div class="flex justify-between py-3"><dt class="text-rentspace-muted">Status</dt><dd class="font-semibold">{{ ucfirst($property->status) }}</dd></div>
        </dl>
        @if($property->description)<p class="mt-4 text-sm leading-6 text-rentspace-muted">{{ $property->description }}</p>@endif
    </x-card>
</section>
@endsection
