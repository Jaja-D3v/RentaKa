<div class="ios-grid">
    @forelse($listings as $listing)
        @php
            $cover = $listing->unit->images->firstWhere('is_primary', true) ?: $listing->unit->images->first();
            $coverUrl = $cover ? route('media.apartments.show', $cover) : null;
            $documentRoot = $documentRoot ?? realpath((string) request()->server('DOCUMENT_ROOT'));
            $projectRoot = $projectRoot ?? realpath(base_path());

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
                            <a class="ios-secondary-action" href="{{ route('listings.show', $listing) }}"><i data-lucide="file-text" aria-hidden="true"></i><span>View details</span></a>
                            @if($listing->unit->property->latitude !== null && $listing->unit->property->longitude !== null)
                                <a class="ios-secondary-action" href="{{ route('listings.show', $listing) }}#location-map"><i data-lucide="map" aria-hidden="true"></i><span>View map</span></a>
                            @else
                                <span class="ios-secondary-action is-disabled" aria-disabled="true" title="Location unavailable"><i data-lucide="map" aria-hidden="true"></i><span>View map</span></span>
                            @endif
                        </div>
                        @if($listing->unit->property->latitude !== null && $listing->unit->property->longitude !== null)
                            <a class="ios-directions-action" href="{{ route('listings.show', $listing) }}#location-map"><i data-lucide="navigation" aria-hidden="true"></i><span>Get directions</span></a>
                        @else
                            <span class="ios-directions-action is-disabled" aria-disabled="true" title="Directions unavailable until a location is added"><i data-lucide="navigation" aria-hidden="true"></i><span>Get directions</span></span>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="ios-empty">
            @if($location !== '')
                <h3>No available apartments or rooms found in this location.</h3>
                <p><a href="{{ route('home') }}" class="font-semibold text-rentspace-green" data-inventory-clear>Clear the search to view all available listings.</a></p>
            @else
                <h3>No available apartments yet</h3>
                <p>New approved rentals will appear here.</p>
            @endif
        </div>
    @endforelse
</div>

@if($listings->hasPages())
    <div class="mt-10" data-inventory-pagination>{{ $listings->links() }}</div>
@endif
