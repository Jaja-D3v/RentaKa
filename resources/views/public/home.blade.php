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

            <div class="ios-hero-copy mx-auto max-w-[1360px] px-5 py-16 sm:px-8 lg:px-10">
                <p class="ios-eyebrow">RentSpace</p>
                <h1>Find your space.<br><span>Make it home.</span></h1>
                <p>Available apartments and rooms, with the details and directions that make choosing easier.</p>
                <form method="get" action="{{ route('home') }}" class="ios-search">
                    <i data-lucide="search" aria-hidden="true"></i>
                    <label class="sr-only" for="city">Search apartments by city</label>
                    <input id="city" name="city" value="{{ request('city') }}" placeholder="Search by city">
                    <button>Explore <span>→</span></button>
                </form>
                <a class="ios-scroll" href="#available-spaces">Explore available homes <span>↓</span></a>
            </div>
        </section>

        <section id="available-spaces" class="ios-listings mx-auto max-w-[1360px] px-5 py-16 sm:px-8 lg:px-10">
            <div class="ios-section-head">
                <div>
                    <p class="ios-eyebrow">Live inventory</p>
                    <h2>Available Apartments<br>and Rooms</h2>
                </div>
                <p>{{ $listings->total() }} spaces currently ready to explore.</p>
            </div>

            <div class="ios-grid">
                @forelse($listings as $listing)
                    @php
                        $cover = $listing->unit->images->firstWhere('is_primary', true) ?: $listing->unit->images->first();
                        $coverUrl = $cover ? route('media.apartments.show', $cover) : null;

                        if ($coverUrl && $documentRoot && $projectRoot && $documentRoot !== realpath(public_path()) && str_starts_with($projectRoot, $documentRoot.DIRECTORY_SEPARATOR)) {
                            $coverPath = parse_url($coverUrl, PHP_URL_PATH) ?: $coverUrl;
                            $baseUrl = rtrim(request()->getBaseUrl(), '/');

                            if ($baseUrl && str_starts_with($coverPath, $baseUrl.'/')) {
                                $coverPath = substr($coverPath, strlen($baseUrl));
                            }

                            $coverUrl = $baseUrl.'/public'.$coverPath;
                        }
                    @endphp
                    <article class="ios-card">
                        <div class="ios-card-image">
                            @if($cover)
                                <img loading="lazy" src="{{ $coverUrl }}" alt="{{ $cover->alt_text ?: $listing->title }}" onerror="this.hidden=true; this.nextElementSibling.hidden=false;">
                                <div class="ios-placeholder" hidden><i data-lucide="building-2" aria-hidden="true"></i><span class="sr-only">No property photo available</span></div>
                            @else
                                <div class="ios-placeholder"><i data-lucide="building-2"></i></div>
                            @endif
                            <span>Available</span>
                            <div class="ios-card-info">
                                <p class="ios-location">{{ $listing->unit->property->city }} · {{ $listing->unit->property->name }}</p>
                                <h3>{{ $listing->title }}</h3>
                                <p class="ios-price">₱{{ number_format($listing->unit->monthly_rent_centavos / 100, 2) }} <small>/ month</small></p>
                            <div class="ios-actions">
                                <div class="ios-secondary-actions">
                                    <a class="ios-secondary-action" href="{{ route('listings.show', $listing) }}">
                                        <i data-lucide="file-text" aria-hidden="true"></i>
                                        <span>View details</span>
                                    </a>
                                @if($listing->unit->property->latitude !== null && $listing->unit->property->longitude !== null)
                                        <a class="ios-secondary-action" href="{{ route('listings.show', $listing) }}#location-map">
                                            <i data-lucide="map" aria-hidden="true"></i>
                                            <span>View map</span>
                                        </a>
                                @else
                                        <span class="ios-secondary-action is-disabled" aria-disabled="true" title="Location unavailable">
                                            <i data-lucide="map" aria-hidden="true"></i>
                                            <span>View map</span>
                                        </span>
                                @endif
                                </div>
                                @if($listing->unit->property->latitude !== null && $listing->unit->property->longitude !== null)
                                    <a class="ios-directions-action" href="{{ route('listings.show', $listing) }}#location-map">
                                        <i data-lucide="navigation" aria-hidden="true"></i>
                                        <span>Get directions</span>
                                    </a>
                                @else
                                    <span class="ios-directions-action is-disabled" aria-disabled="true" title="Directions unavailable until a location is added">
                                        <i data-lucide="navigation" aria-hidden="true"></i>
                                        <span>Get directions</span>
                                    </span>
                                @endif
                            </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="ios-empty">
                        <h3>No available apartments yet</h3>
                        <p>New approved rentals will appear here.</p>
                    </div>
                @endforelse
            </div>

            @if($listings->hasPages())
                <div class="mt-10">{{ $listings->links() }}</div>
            @endif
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
