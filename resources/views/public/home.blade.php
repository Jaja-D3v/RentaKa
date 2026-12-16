@extends('layouts.app')

@section('content')
    @php
        $heroImagePath = 'images/rentspace-architectural-hero.webp';
        $heroImageUrl = asset($heroImagePath);

        // XAMPP serves this project from its repository directory during local development.
        // A production virtual host should use public/ as its document root, where asset() is sufficient.
        $documentRoot = realpath((string) request()->server('DOCUMENT_ROOT'));
        $projectRoot = realpath(base_path());

        if (
            $documentRoot
            && $projectRoot
            && $documentRoot !== realpath(public_path())
            && str_starts_with($projectRoot, $documentRoot.DIRECTORY_SEPARATOR)
            && !str_ends_with(rtrim(request()->getBaseUrl(), '/'), '/public')
        ) {
            $heroImageUrl = rtrim(request()->getBaseUrl(), '/').'/public/'.$heroImagePath;
        }
    @endphp

    <div class="ios-scroll-progress" data-scroll-progress aria-hidden="true"></div>

    <main class="ios-landing rs-landing">
        <section class="ios-hero rs-hero">
            <img
                class="ios-photo ios-hero-background"
                src="{{ $heroImageUrl }}"
                alt=""
                aria-hidden="true"
                fetchpriority="high"
                decoding="async"
            >
            <div class="ios-hero-overlay" aria-hidden="true"></div>

            <div class="ios-hero-layout mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-10">
            <div class="ios-hero-copy py-16">
                <p class="ios-eyebrow">RentSpace</p>
                <h1><span class="ios-hero-heading-primary">Find your space.</span><span>Make it home.</span></h1>
                <p>Available apartments and rooms, with the details and directions that make choosing easier.</p>
                <form method="get" action="{{ route('home') }}" class="ios-search" data-hero-inventory-search>
                    <i data-lucide="search" aria-hidden="true"></i>
                    <label class="sr-only" for="city">Search apartments by city</label>
                    <input id="city" name="city" value="{{ $location }}" placeholder="Search by city" data-hero-inventory-location>
                    <button type="submit" data-hero-inventory-button>Explore <span>→</span></button>
                </form>
                <a class="ios-scroll" href="#available-spaces">Explore available homes <span>↓</span></a>
            </div>
            <aside class="ios-map-preview" aria-labelledby="map-preview-heading">
                <a class="ios-map-preview-orb" href="{{ route('listings.explore-map') }}" aria-label="Explore apartments on the map">
                    <span class="ios-map-preview-land land-one"></span><span class="ios-map-preview-land land-two"></span><span class="ios-map-preview-route route-one"></span><span class="ios-map-preview-route route-two"></span>
                    <span class="ios-map-preview-pin pin-one"></span><span class="ios-map-preview-pin pin-two"></span><span class="ios-map-preview-pin pin-three"></span>
                </a>
                <p class="ios-eyebrow">Map explorer</p>
                <h2 id="map-preview-heading">Explore apartments on the map</h2>
                <p>See available homes and rooms across registered locations.</p>
                <a class="ios-map-preview-button" href="{{ route('listings.explore-map') }}"><i data-lucide="map" aria-hidden="true"></i><span>View map</span></a>
            </aside>
            </div>
        </section>

        <section id="available-spaces" class="ios-listings mx-auto max-w-[1360px] px-5 py-16 sm:px-8 lg:px-10">
            <div class="ios-section-head">
                <div>
                    <p class="ios-eyebrow">Live inventory</p>
                    <h2>Available Apartments<br>and Rooms</h2>
                </div>
                <p data-inventory-count>{{ $listings->total() }} spaces currently ready to explore.</p>
            </div>

            <form method="get" action="{{ route('home') }}" class="ios-location-search" role="search" data-inventory-search>
                <i data-lucide="map-pin" aria-hidden="true"></i>
                <label class="sr-only" for="inventory-location">Search available apartments by location</label>
                <input id="inventory-location" name="location" value="{{ $location }}" placeholder="Search by city, municipality, or location...">
                <a href="{{ route('home') }}" class="ios-location-search-clear" data-inventory-clear aria-label="Clear location search" @if($location === '') hidden @endif><i data-lucide="x" aria-hidden="true"></i><span>Clear</span></a>
                <button type="submit" data-inventory-search-button><i data-lucide="search" aria-hidden="true"></i><span data-inventory-search-label>Search</span></button>
            </form>
            <p class="ios-location-search-status" data-inventory-status aria-live="polite"></p>

            <div data-inventory-results>@include('public.partials.inventory-results', ['listings' => $listings, 'location' => $location])</div>
        </section>

        <section class="ios-bento">
            <div class="mx-auto grid max-w-[1360px] gap-4 px-5 py-16 sm:px-8 md:grid-cols-2 lg:px-10">
                <article><i data-lucide="search"></i><h3>Discover what fits</h3><p>Browse actual available rentals without signing in.</p></article>
                <article class="ios-bento-map"><i data-lucide="map-pin"></i><h3>Know where you’re going</h3><p>Open the confirmed property location and directions when available.</p></article>
                <article><i data-lucide="image"></i><h3>See the space</h3><p>Explore landlord-provided apartment photography.</p></article>
            </div>
        </section>

        <footer class="ios-footer">
            <div class="mx-auto max-w-[1360px] px-5 py-16 sm:px-8 lg:px-10">
                <p class="ios-eyebrow">RentSpace</p>
                <h2>Your next chapter<br>starts here.</h2>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#available-spaces">Explore homes</a>
                    <a href="{{ route('login', ['mode' => 'application']) }}">List your space</a>
                    <a href="{{ route('login') }}">Sign in</a>
                </div>
            </div>
        </footer>
    </main>
@endsection
