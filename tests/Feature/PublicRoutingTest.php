<?php

namespace Tests\Feature;

use App\Models\ApartmentListing;
use App\Models\ApartmentUnit;
use App\Models\Landlord;
use App\Models\Property;
use App\Services\NearbyPlacesDatabase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicRoutingTest extends TestCase
{
    use RefreshDatabase;
    private string $nearbyDatabase;
    protected function setUp(): void
    {
        parent::setUp();
        $this->nearbyDatabase = storage_path('framework/testing-nearby-'.uniqid().'.sqlite');
        config(['database.connections.nearby_places.database' => $this->nearbyDatabase]);
        $pdo = new \PDO('sqlite:'.$this->nearbyDatabase);
        NearbyPlacesDatabase::createSchema($pdo);
        $pdo->prepare('INSERT INTO nearby_places (osm_id,osm_type,name,category,latitude,longitude,imported_at) VALUES (?,?,?,?,?,?,?)')->execute(['1', 'node', 'Test Clinic', 'health', 14.6000, 120.9850, now()->toIso8601String()]);
        $pdo->prepare('INSERT INTO nearby_places (osm_id,osm_type,name,category,latitude,longitude,imported_at) VALUES (?,?,?,?,?,?,?)')->execute(['2', 'node', 'Fallback Cafe', 'food', 14.6001, 120.9851, now()->toIso8601String()]);
    }
    protected function tearDown(): void
    {
        \Illuminate\Support\Facades\DB::purge('nearby_places');
        @unlink($this->nearbyDatabase);
        parent::tearDown();
    }
    private function listing(bool $published = true, ?float $latitude = 14.5995): ApartmentListing
    {
        $l = Landlord::create(['business_name' => 'Map', 'status' => 'active']);
        $p = Property::create(['landlord_id' => $l->id, 'name' => 'Mapped', 'address' => 'Detected', 'city' => 'Manila', 'latitude' => $latitude, 'longitude' => $latitude ? 120.9842 : null]);
        $u = ApartmentUnit::create(['landlord_id' => $l->id, 'property_id' => $p->id, 'unit_code' => 'M1', 'monthly_rent_centavos' => 100000, 'availability_status' => 'available']);
        return ApartmentListing::create(['landlord_id' => $l->id, 'apartment_unit_id' => $u->id, 'title' => 'Mapped listing', 'publication_status' => $published ? 'published' : 'draft', 'moderated' => $published]);
    }
    public function test_guest_can_get_valid_driving_route_for_published_mapped_listing(): void
    {
        Http::fake(['*' => Http::response(['routes' => [['distance' => 1234, 'duration' => 456, 'geometry' => ['coordinates' => [[120.9, 14.5], [120.98, 14.59]]]]]], 200)]);
        $listing = $this->listing();
        $this->get(route('listings.route', ['listing' => $listing, 'latitude' => 14.5, 'longitude' => 120.9]))->assertOk()->assertJsonPath('route.distance', 1234);
    }
    public function test_unpublished_and_missing_location_routes_are_not_exposed(): void
    {
        $this->get(route('listings.route', ['listing' => $this->listing(false), 'latitude' => 14.5, 'longitude' => 120.9]))->assertNotFound();
        $this->get(route('listings.route', ['listing' => $this->listing(true, null), 'latitude' => 14.5, 'longitude' => 120.9]))->assertNotFound();
    }
    public function test_invalid_start_coordinates_are_rejected(): void
    {
        $this->getJson(route('listings.route', ['listing' => $this->listing(), 'latitude' => 91, 'longitude' => 120.9]))->assertStatus(422);
    }
    public function test_guest_can_fetch_nearby_osm_places_for_a_published_mapped_listing(): void
    {
        $listing = $this->listing();
        $this->getJson(route('listings.nearby', ['listing' => $listing, 'radius' => 1000, 'categories' => ['health']]))
            ->assertOk()->assertJsonPath('places.0.name', 'Test Clinic')->assertJsonPath('places.0.category', 'health');
    }
    public function test_nearby_route_rejects_destinations_outside_the_supported_radius(): void
    {
        $listing = $this->listing();
        $this->getJson(route('listings.nearby-route', ['listing' => $listing, 'latitude' => 15.5, 'longitude' => 121.5]))->assertStatus(422);
    }
    public function test_nearby_lookup_uses_local_database_without_an_http_request(): void
    {
        Http::fake();
        $listing = $this->listing();
        $this->getJson(route('listings.nearby', ['listing' => $listing, 'radius' => 1000, 'categories' => ['food']]))
            ->assertOk()->assertJsonPath('places.0.name', 'Fallback Cafe');
        Http::assertNothingSent();
    }
    public function test_live_inventory_filters_available_listings_by_property_location_fields(): void
    {
        $matching = $this->listing();
        $matching->update(['title' => 'Calamba apartment']);
        $matching->unit->property->update(['city' => 'Calamba', 'barangay' => 'Real', 'address' => 'Mariano Street', 'province' => 'Laguna']);

        $other = $this->listing();
        $other->update(['title' => 'Manila apartment']);

        $this->get(route('home', ['location' => '  CALAM  ']))
            ->assertOk()->assertSee('Calamba apartment')->assertDontSee('Manila apartment')->assertSee('1 spaces currently ready to explore.')
            ->assertSee('data-hero-inventory-search', false)->assertSee('data-inventory-search', false);
        $this->get(route('home', ['location' => 'real']))
            ->assertOk()->assertSee('Calamba apartment')->assertDontSee('Manila apartment');
        $this->get(route('home', ['location' => 'mariano']))
            ->assertOk()->assertSee('Calamba apartment')->assertDontSee('Manila apartment');
        $this->getJson(route('home', ['location' => 'calamba']))
            ->assertOk()->assertJsonPath('count', 1)->assertJsonStructure(['html', 'count']);
        $this->get(route('home', ['location' => 'no matching place']))
            ->assertOk()->assertSee('No available apartments or rooms found in this location.');
    }
    public function test_public_discovery_map_returns_only_eligible_mapped_properties(): void
    {
        $eligible = $this->listing();
        $eligible->unit->property->update(['name' => 'Calamba Residences', 'city' => 'Calamba', 'barangay' => 'Real']);

        $missingCoordinates = $this->listing();
        $missingCoordinates->unit->property->update(['city' => 'Calamba', 'latitude' => null, 'longitude' => null]);

        $this->getJson(route('listings.map', ['location' => '  CALAM  ']))
            ->assertOk()
            ->assertJsonCount(1, 'properties')
            ->assertJsonPath('properties.0.name', 'Calamba Residences')
            ->assertJsonPath('properties.0.city', 'Calamba')
            ->assertJsonPath('properties.0.available_units', 1)
            ->assertJsonStructure(['properties' => [['id', 'name', 'barangay', 'city', 'latitude', 'longitude', 'url', 'available_units', 'from_price_centavos', 'thumbnail_url']]]);
    }
    public function test_map_explorer_is_public_and_can_include_eligible_unmapped_properties_in_its_listing_data(): void
    {
        $mapped = $this->listing();
        $unmapped = $this->listing(true, null);

        $this->get(route('listings.explore-map'))
            ->assertOk()
            ->assertSee('Explore Available Apartments')
            ->assertSee('data-map-explorer', false);

        $this->getJson(route('listings.map', ['include_unmapped' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'properties')
            ->assertJsonCount(1, 'unmapped_properties')
            ->assertJsonPath('properties.0.id', $mapped->unit->property_id)
            ->assertJsonPath('unmapped_properties.0.id', $unmapped->unit->property_id);
    }
}
