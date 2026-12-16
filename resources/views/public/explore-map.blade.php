@extends('layouts.app')

@section('content')
    <main class="map-explorer" data-map-explorer data-discovery-url="{{ route('listings.map') }}">
        <div class="map-explorer-head">
            <a class="map-explorer-back" href="{{ route('home') }}"><i data-lucide="arrow-left" aria-hidden="true"></i><span>Back to home</span></a>
            <p class="ios-eyebrow">Apartment map explorer</p>
            <h1>Explore Available Apartments</h1>
            <p>Discover registered apartments and rooms across the Philippines. Explore their locations and find a property that suits your needs.</p>
            <form class="map-explorer-search" data-map-explorer-search role="search">
                <i data-lucide="map-pin" aria-hidden="true"></i>
                <label class="sr-only" for="map-explorer-location">Search apartments by location</label>
                <input id="map-explorer-location" name="location" placeholder="Search by city, municipality, or location...">
                <button type="button" data-map-explorer-clear hidden>Clear</button>
                <button type="submit"><i data-lucide="search" aria-hidden="true"></i><span>Search</span></button>
            </form>
        </div>
        <div class="map-explorer-shell">
            <aside class="map-explorer-listing-panel">
                <div class="map-explorer-listing-heading"><h2>Available properties</h2><p data-map-explorer-count aria-live="polite">Loading properties...</p></div>
                <p class="map-explorer-status" data-map-explorer-status aria-live="polite">Loading available properties...</p>
                <div class="map-explorer-listings" data-map-explorer-listings></div>
            </aside>
            <section class="map-explorer-map-wrap" aria-label="Map of available apartments">
                <div class="map-explorer-canvas" data-map-explorer-canvas data-tile-url="{{ config('services.mapping.tile_url') }}" data-attribution="{{ config('services.mapping.tile_attribution') }}"></div>
            </section>
        </div>
    </main>
@endsection
