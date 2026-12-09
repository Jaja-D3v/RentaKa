<?php

namespace Tests\Feature;

use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Property;
use App\Models\ApartmentUnit;
use App\Models\ApartmentListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use App\Services\MappingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Tests\TestCase;

class MappingFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    private function landlordFixture(): array
    {
        $landlord = Landlord::create(['business_name' => 'Map Workspace', 'status' => 'active']);
        $owner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $owner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $property = Property::create([
            'landlord_id' => $landlord->id,
            'name' => 'Mapped Property',
            'address' => 'Ayala Avenue',
            'city' => 'Makati',
            'latitude' => 14.554729,
            'longitude' => 121.024445,
        ]);
        return compact('landlord', 'owner', 'property');
    }

    public function test_nominatim_geocoding_is_user_triggered_cached_and_workspace_owned(): void
    {
        Http::fake([
            '*' => Http::response([[
                'display_name' => 'Ayala Avenue, Makati',
                'lat' => '14.554729',
                'lon' => '121.024445',
            ]], 200),
        ]);
        $f = $this->landlordFixture();

        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->postJson(route('landlord.mapping.geocode'), ['query' => 'Ayala Avenue, Makati'])
            ->assertOk()
            ->assertJsonPath('results.0.latitude', 14.554729);

        $service = app(MappingService::class);
        $service->geocode('Ayala Avenue, Makati');
        $service->geocode('Ayala Avenue, Makati');
        Http::assertSentCount(1);

        $other = Landlord::create(['business_name' => 'Other Map', 'status' => 'active']);
        $otherOwner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $other->id, 'user_id' => $otherOwner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $this->actingAs($otherOwner)->withSession(['landlord_id' => $other->id])
            ->patch(route('landlord.properties.location', $f['property']), ['latitude' => 14.55, 'longitude' => 121.02])
            ->assertNotFound();
    }

    public function test_property_location_can_be_saved_and_rendered_for_public_listing(): void
    {
        $f = $this->landlordFixture();
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->patch(route('landlord.properties.location', $f['property']), ['latitude' => 14.6000, 'longitude' => 121.0000])
            ->assertRedirect();
        $this->assertDatabaseHas('properties', ['id' => $f['property']->id, 'latitude' => 14.6000, 'longitude' => 121.0000]);
    }

    public function test_reverse_geocoding_is_user_triggered_and_validated(): void
    {
        Http::fake([
            '*' => Http::response(['display_name' => 'Makati, Philippines'], 200),
        ]);
        $f = $this->landlordFixture();
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->postJson(route('landlord.mapping.reverse'), ['latitude' => 91, 'longitude' => 121])
            ->assertStatus(422);
        $otherOwner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $f['landlord']->id, 'user_id' => $otherOwner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.2'])->actingAs($otherOwner)->withSession(['landlord_id' => $f['landlord']->id])
            ->postJson(route('landlord.mapping.reverse'), ['latitude' => 14.554729, 'longitude' => 121.024445])
            ->assertOk()
            ->assertJsonPath('result.label', 'Makati, Philippines');
    }

    public function test_authentication_and_malformed_coordinates_are_rejected(): void
    {
        $f = $this->landlordFixture();
        $this->patch(route('landlord.properties.location', $f['property']), ['latitude' => 14.55, 'longitude' => 121.02])->assertRedirect(route('login'));

        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $this->actingAs($tenant)->patch(route('landlord.properties.location', $f['property']), ['latitude' => 14.55, 'longitude' => 121.02])->assertForbidden();

        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->patch(route('landlord.properties.location', $f['property']), ['latitude' => 91, 'longitude' => 121])
            ->assertRedirect()->assertSessionHasErrors('latitude');
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->patch(route('landlord.properties.location', $f['property']), ['latitude' => 'bad', 'longitude' => 121])
            ->assertRedirect()->assertSessionHasErrors('latitude');
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->patch(route('landlord.properties.location', $f['property']), ['latitude' => 14.55, 'longitude' => -181])
            ->assertRedirect()->assertSessionHasErrors('longitude');
    }

    public function test_empty_geocoding_response_is_handled(): void
    {
        $f = $this->landlordFixture();
        Http::fake(['*' => Http::response([], 200)]);
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->postJson(route('landlord.mapping.geocode'), ['query' => 'Nowhere Address'])
            ->assertOk()->assertJsonCount(0, 'results');

    }

    public function test_provider_error_response_is_handled(): void
    {
        Http::fake(['*' => Http::response(['error' => 'provider unavailable'], 503)]);
        $failedQuery = 'Provider failure '.Str::uuid();
        $providerException = null;
        try {
            app(MappingService::class)->geocode($failedQuery, false);
        } catch (\Throwable $e) {
            $providerException = $e;
        }
        $this->assertNotNull($providerException);
        $this->assertStringContainsString('unavailable', $providerException->getMessage());
    }

    public function test_provider_connection_failure_is_handled(): void
    {
        Http::fake(['*' => Http::failedConnection()]);
        $timeoutQuery = 'Provider timeout '.Str::uuid();
        $timeoutException = null;
        try {
            app(MappingService::class)->geocode($timeoutQuery, false);
        } catch (\Throwable $e) {
            $timeoutException = $e;
        }
        $this->assertNotNull($timeoutException);
    }

    public function test_geocode_endpoint_is_throttled(): void
    {
        Http::fake(['*' => Http::response([], 200)]);
        $f = $this->landlordFixture();
        $this->actingAs($f['owner'])->withServerVariables(['REMOTE_ADDR' => '127.0.0.10'])->withSession(['landlord_id' => $f['landlord']->id])
            ->postJson(route('landlord.mapping.geocode'), ['query' => 'Ayala Avenue Makati'])
            ->assertOk();
        $this->actingAs($f['owner'])->withServerVariables(['REMOTE_ADDR' => '127.0.0.10'])->withSession(['landlord_id' => $f['landlord']->id])
            ->postJson(route('landlord.mapping.geocode'), ['query' => 'Ayala Avenue Makati'])
            ->assertStatus(429);
    }

    public function test_property_detail_persists_location_and_public_listing_hides_missing_or_unpublished_locations(): void
    {
        $f = $this->landlordFixture();
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.properties.show', $f['property']))
            ->assertOk()->assertSee('data-location-form', false)->assertSee('Save location');

        $unit = ApartmentUnit::create([
            'landlord_id' => $f['landlord']->id,
            'property_id' => $f['property']->id,
            'unit_code' => 'MAP-101',
            'monthly_rent_centavos' => 2000000,
            'availability_status' => 'available',
        ]);
        $published = ApartmentListing::create([
            'landlord_id' => $f['landlord']->id,
            'apartment_unit_id' => $unit->id,
            'title' => 'Mapped Apartment',
            'publication_status' => 'published',
            'moderated' => true,
        ]);

        $this->get(route('listings.show', $published))
            ->assertOk()->assertSee('data-rentspace-map', false)->assertSee('Get directions');

        $f['property']->update(['latitude' => null, 'longitude' => null]);
        $this->get(route('listings.show', $published))
            ->assertOk()->assertSee('No verified location selected');

        $published->update(['publication_status' => 'draft']);
        $this->get(route('listings.show', $published))->assertNotFound();
    }
}
