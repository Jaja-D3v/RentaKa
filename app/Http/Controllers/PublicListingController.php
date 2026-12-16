<?php

namespace App\Http\Controllers;

use App\Models\ApartmentListing;
use Illuminate\Http\Request;
use App\Services\NearbyPlacesService;
use App\Services\RoutingService;
use App\Exceptions\NearbyPlacesDatabaseUnavailable;

class PublicListingController extends Controller
{
    public function index(Request $r)
    {
        $location = trim((string) $r->input('location', $r->input('city', '')));
        $listings = $this->publicListingsQuery($location)
            ->with(['unit.property', 'unit.images'])
            ->paginate(9)
            ->withQueryString();
        if ($r->expectsJson()) {
            return response()->json([
                'html' => view('public.partials.inventory-results', compact('listings', 'location'))->render(),
                'count' => $listings->total(),
            ]);
        }
        return view('public.home', compact('listings', 'location'));
    }
    public function exploreMap()
    {
        return view('public.explore-map');
    }
    /** Lightweight, public-only map previews grouped by property. */
    public function map(Request $request)
    {
        $data = $request->validate(['location' => 'nullable|string|max:200', 'include_unmapped' => 'nullable|boolean']);
        $location = trim((string) ($data['location'] ?? ''));
        $listings = $this->publicListingsQuery($location)
            ->with([
                'unit:id,property_id,monthly_rent_centavos',
                'unit.property:id,name,barangay,city,latitude,longitude',
                'unit.primaryImage:id,apartment_unit_id,path,alt_text,is_primary,sort_order',
            ])
            ->get(['id', 'apartment_unit_id', 'title']);
        $properties = $listings->groupBy(fn (ApartmentListing $listing) => $listing->unit->property_id)
            ->map(function ($propertyListings) {
                $property = $propertyListings->first()->unit->property;
                $primary = $propertyListings->sortBy('unit.monthly_rent_centavos')->first();
                $image = $propertyListings->map(fn (ApartmentListing $listing) => $listing->unit->primaryImage)->filter()->sortBy('sort_order')->first();
                return [
                    'id' => $property->id,
                    'name' => $property->name,
                    'barangay' => $property->barangay,
                    'city' => $property->city,
                    'latitude' => $property->latitude !== null ? (float) $property->latitude : null,
                    'longitude' => $property->longitude !== null ? (float) $property->longitude : null,
                    'url' => route('listings.show', $primary),
                    'available_units' => $propertyListings->count(),
                    'from_price_centavos' => (int) $propertyListings->min(fn (ApartmentListing $listing) => $listing->unit->monthly_rent_centavos),
                    'thumbnail_url' => $image ? route('media.apartments.show', $image) : null,
                ];
            })->values();
        $hasValidCoordinates = fn (array $property) => $property['latitude'] !== null
            && $property['longitude'] !== null
            && $property['latitude'] >= -90 && $property['latitude'] <= 90
            && $property['longitude'] >= -180 && $property['longitude'] <= 180;
        $response = ['properties' => $properties->filter($hasValidCoordinates)->values()];
        if ($request->boolean('include_unmapped')) {
            $response['unmapped_properties'] = $properties->reject($hasValidCoordinates)->values();
        }
        return response()->json($response);
    }
    public function show(ApartmentListing $listing)
    {
        abort_unless($this->isPublic($listing), 404);
        $listing->load('unit.property.landlord', 'unit.images');
        return view('public.show', compact('listing'));
    }
    public function route(Request $request, ApartmentListing $listing, RoutingService $routing)
    {
        abort_unless($this->isPublic($listing), 404);
        $property=$listing->unit->property; abort_unless($property && $property->latitude !== null && $property->longitude !== null, 404);
        $data=$request->validate(['latitude'=>'required|numeric|between:-90,90','longitude'=>'required|numeric|between:-180,180']);
        try { return response()->json(['route'=>$routing->driving((float)$data['latitude'],(float)$data['longitude'],(float)$property->latitude,(float)$property->longitude)]); }
        catch (\Throwable $e) { report($e); return response()->json(['message'=>'Directions are currently unavailable. You can still open Google Maps.'],503); }
    }
    /** Returns cached OSM establishments for the listing's confirmed location. */
    public function nearby(Request $request, ApartmentListing $listing, NearbyPlacesService $places)
    {
        abort_unless($this->isPublic($listing), 404);
        $property = $listing->unit->property;
        abort_unless($property && $property->latitude !== null && $property->longitude !== null, 404);
        $data = $request->validate(['radius' => 'required|integer|in:500,1000,3000,5000', 'categories' => 'required|array|min:1|max:10', 'categories.*' => 'required|string|in:health,education,grocery,mall,food,pharmacy,convenience,transport,finance,recreation']);
        try { return response()->json(['places' => $places->find((float) $property->latitude, (float) $property->longitude, $data['radius'], $data['categories'])]); }
        catch (NearbyPlacesDatabaseUnavailable $e) { report($e); return response()->json(['message' => 'Nearby places data has not been imported yet. Please ask an administrator to run nearby-places:import.'], 503); }
        catch (\Throwable $e) { report($e); return response()->json(['message' => 'Nearby places are temporarily unavailable. Please try again later.'], 503); }
    }
    /** Routes from the apartment to a nearby marker, bounded to the selected map radius. */
    public function nearbyRoute(Request $request, ApartmentListing $listing, RoutingService $routing, NearbyPlacesService $places)
    {
        abort_unless($this->isPublic($listing), 404);
        $property = $listing->unit->property;
        abort_unless($property && $property->latitude !== null && $property->longitude !== null, 404);
        $data = $request->validate(['latitude' => 'required|numeric|between:-90,90', 'longitude' => 'required|numeric|between:-180,180']);
        abort_if($places->distance((float) $property->latitude, (float) $property->longitude, (float) $data['latitude'], (float) $data['longitude']) > 5500, 422, 'Destination must be a nearby place.');
        try { return response()->json(['route' => $routing->driving((float) $property->latitude, (float) $property->longitude, (float) $data['latitude'], (float) $data['longitude'])]); }
        catch (\Throwable $e) { report($e); return response()->json(['message' => 'Travel estimate is currently unavailable.'], 503); }
    }
    private function isPublic(ApartmentListing $listing): bool
    {
        return $listing->publication_status === 'published' && $listing->moderated && $listing->unit->availability_status === 'available' && $listing->unit->property->landlord->status === 'active';
    }
    private function publicListingsQuery(string $location)
    {
        return ApartmentListing::query()
            ->where('publication_status', 'published')
            ->where('moderated', true)
            ->whereHas('unit', fn ($q) => $q->where('availability_status', 'available'))
            ->whereHas('unit.property.landlord', fn ($q) => $q->where('status', 'active'))
            ->when($location !== '', function ($query) use ($location) {
                $like = '%'.mb_strtolower($location).'%';
                $query->whereHas('unit.property', function ($property) use ($like) {
                    $property->where(function ($fields) use ($like) {
                        $fields->whereRaw('LOWER(city) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(barangay) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(address) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(province) LIKE ?', [$like]);
                    });
                });
            });
    }
}
