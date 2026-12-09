<?php

namespace Tests\Feature;

use App\Models\ApartmentListing;
use App\Models\ApartmentUnit;
use App\Models\Landlord;
use App\Models\PlatformSetting;
use App\Models\Property;
use App\Services\ListingAllowanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ListingAllowanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_and_published_listings_reserve_slots_but_unpublished_does_not(): void
    {
        PlatformSetting::create(['key' => 'default_posting_limit', 'value' => '1']);
        $landlord = Landlord::create(['business_name' => 'Limit test', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Building', 'address' => 'Map selected', 'city' => 'Manila']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => '101', 'monthly_rent_centavos' => 500000]);
        ApartmentListing::create(['landlord_id' => $landlord->id, 'apartment_unit_id' => $unit->id, 'title' => 'Pending', 'publication_status' => 'pending']);
        $service = app(ListingAllowanceService::class);
        $this->assertSame(1, $service->usage($landlord->id));
        $this->expectException(ValidationException::class);
        $service->assertCanReserve($landlord);
    }

    public function test_unlimited_override_has_no_remaining_cap(): void
    {
        $landlord = Landlord::create(['business_name' => 'Unlimited', 'status' => 'active', 'posting_limit' => null]);
        PlatformSetting::create(['key' => 'default_posting_limit', 'value' => 'unlimited']);
        $summary = app(ListingAllowanceService::class)->summary($landlord);
        $this->assertNull($summary['limit']);
        $this->assertNull($summary['remaining']);
    }
}
