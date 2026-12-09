@extends('layouts.app')
@section('content')
<main class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
    <nav aria-label="Breadcrumb" class="mb-5 flex items-center gap-2 text-sm"><a href="{{ route('home') }}" class="text-rentspace-muted">Apartments</a><i data-lucide="chevron-right" class="size-4 text-rentspace-muted" aria-hidden="true"></i><span class="font-semibold">{{ $listing->unit->property->city }}</span></nav>
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div>
            @if($listing->unit->images->isNotEmpty())<div class="grid gap-3 sm:grid-cols-2"><img class="min-h-72 h-full w-full rounded-xl border border-rentspace-line object-cover shadow-rentspace-card sm:col-span-2" src="{{ route('media.apartments.show', $listing->unit->images->firstWhere('is_primary', true) ?: $listing->unit->images->first()) }}" alt="{{ ($listing->unit->images->firstWhere('is_primary', true) ?: $listing->unit->images->first())->alt_text ?: $listing->title }}">@foreach($listing->unit->images->where('is_primary', false)->take(4) as $image)<img class="h-40 w-full rounded-lg border border-rentspace-line object-cover" src="{{ route('media.apartments.show', $image) }}" alt="{{ $image->alt_text ?: $listing->title }}">@endforeach</div>@else<div class="grid min-h-72 place-items-center rounded-xl border border-rentspace-line bg-rentspace-lime/35 shadow-rentspace-card rentspace-enter"><div class="text-center"><div class="mx-auto grid size-16 place-items-center rounded-full bg-white text-rentspace-green"><i data-lucide="building-2" aria-hidden="true"></i></div><p class="mt-3 text-sm font-semibold text-rentspace-green">{{ $listing->unit->unit_type }}</p></div></div>@endif
            <div id="location-map" class="mt-6"><x-property-map :property="$listing->unit->property" height="h-72" /></div>
            @if(!is_null($listing->unit->property->latitude) && !is_null($listing->unit->property->longitude))
            <div class="mt-4 rounded-xl border border-rentspace-line bg-rentspace-paper/45 p-4" data-route-map data-route-url="{{ route('listings.route',$listing) }}" data-destination-latitude="{{ $listing->unit->property->latitude }}" data-destination-longitude="{{ $listing->unit->property->longitude }}"><p class="font-semibold">Directions</p><p class="mt-1 text-sm text-rentspace-muted" data-route-status>Choose your current location or click the map to select a starting point.</p><div class="mt-3 h-72 rounded-lg border border-rentspace-line" data-route-map-canvas data-tile-url="{{ config('services.mapping.tile_url') }}" data-attribution="{{ config('services.mapping.tile_attribution') }}"></div><div class="mt-3 flex flex-wrap gap-2"><button type="button" data-route-current class="rounded-lg bg-rentspace-green px-3 py-2 text-sm font-semibold text-white">Use my location</button><button type="button" data-route-calculate class="rounded-lg border border-rentspace-line bg-white px-3 py-2 text-sm font-semibold">Get driving directions</button><button type="button" data-route-clear class="rounded-lg border border-rentspace-line bg-white px-3 py-2 text-sm font-semibold">Clear route</button></div><p class="mt-2 text-sm font-semibold" data-route-summary></p></div>
            @endif
            <div class="mt-6"><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">{{ $listing->unit->property->city }}</p><h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $listing->title }}</h1><p class="mt-4 max-w-3xl leading-7 text-rentspace-muted">{{ $listing->description ?: 'Contact the landlord for more details about this apartment.' }}</p></div>
        </div>
        <aside>
            <x-card class="sticky top-24 p-5">
                <p class="text-sm text-rentspace-muted">Monthly rent</p><p class="mt-1 text-3xl font-semibold">₱{{ number_format($listing->unit->monthly_rent_centavos/100,2) }}</p>
                <dl class="mt-6 divide-y divide-rentspace-line border-y border-rentspace-line">
                    <div class="flex justify-between py-3 text-sm"><dt class="text-rentspace-muted">Bedrooms</dt><dd class="font-semibold">{{ $listing->unit->bedrooms }}</dd></div>
                    <div class="flex justify-between py-3 text-sm"><dt class="text-rentspace-muted">Bathrooms</dt><dd class="font-semibold">{{ $listing->unit->bathrooms }}</dd></div>
                    <div class="flex justify-between gap-4 py-3 text-sm"><dt class="text-rentspace-muted">Address</dt><dd class="text-right font-semibold">{{ $listing->unit->property->address }}</dd></div>
                </dl>
                <a class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-rentspace-green px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#124936]" href="mailto:?subject={{ urlencode('Inquiry: '.$listing->title) }}"><i data-lucide="mail" aria-hidden="true"></i>Inquire about this home</a>
                @if(!is_null($listing->unit->property->latitude) && !is_null($listing->unit->property->longitude))
                    <a class="mt-2 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-rentspace-line bg-white px-4 py-2 text-sm font-semibold text-rentspace-ink transition hover:bg-rentspace-paper" target="_blank" rel="noopener noreferrer" href="{{ config('services.mapping.google_directions_url') }}&destination={{ urlencode($listing->unit->property->latitude.','.$listing->unit->property->longitude) }}"><i data-lucide="arrow-right" aria-hidden="true"></i>Get directions</a>
                @endif
            </x-card>
        </aside>
    </div>
</main>
@endsection
