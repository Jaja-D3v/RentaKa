<?php

namespace Tests\Feature;

use App\Models\ApartmentUnit;
use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Lease;
use App\Models\Property;
use App\Models\UtilityMeter;
use App\Models\UtilityRate;
use App\Models\User;
use App\Services\BillingService;
use App\Services\UtilityRateResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class UtilityMeterManagementTest extends TestCase
{
    use RefreshDatabase;

    private function workspace(): array
    {
        $landlord = Landlord::create(['business_name' => 'Utility Test', 'status' => 'active']);
        $owner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $owner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $tenant->id, 'membership_role' => 'TENANT', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Meter House', 'address' => '1 Test', 'city' => 'Manila']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'M-1', 'monthly_rent_centavos' => 1000000]);
        return compact('landlord', 'owner', 'tenant', 'property', 'unit');
    }

    public function test_landlord_can_add_and_replace_a_meter_while_preserving_initial_history(): void
    {
        $w = $this->workspace();
        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])->post(route('landlord.utilities.meters.store'), ['property_id' => $w['property']->id, 'apartment_unit_id' => $w['unit']->id, 'meter_type' => 'water', 'meter_identifier' => 'W-001', 'initial_reading' => '12.500', 'initial_reading_date' => '2026-12-01'])->assertRedirect();
        $meter = UtilityMeter::firstOrFail();
        $this->assertDatabaseHas('utility_meter_readings', ['utility_meter_id' => $meter->id, 'reading' => 12.5, 'reading_type' => 'initial']);
        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])->post(route('landlord.utilities.meters.replace', $meter), ['meter_identifier' => 'W-002', 'initial_reading' => '3.000', 'initial_reading_date' => '2026-12-15', 'replaced_on' => '2026-12-15'])->assertRedirect();
        $this->assertDatabaseHas('utility_meters', ['id' => $meter->id, 'status' => 'replaced']);
        $this->assertDatabaseCount('utility_meter_replacements', 1);
    }

    public function test_duplicate_active_meters_and_cross_workspace_access_are_rejected(): void
    {
        $w = $this->workspace();
        $meter = UtilityMeter::create(['landlord_id' => $w['landlord']->id, 'property_id' => $w['property']->id, 'apartment_unit_id' => $w['unit']->id, 'meter_type' => 'electricity', 'measurement_unit' => 'kwh', 'meter_identifier' => 'E-001', 'initial_reading' => 1, 'initial_reading_date' => '2026-12-01', 'status' => 'active', 'active_key' => 'active']);
        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])->post(route('landlord.utilities.meters.store'), ['property_id' => $w['property']->id, 'apartment_unit_id' => $w['unit']->id, 'meter_type' => 'electricity', 'meter_identifier' => 'E-002', 'initial_reading' => 2, 'initial_reading_date' => '2026-12-02'])->assertStatus(422);
        $other = $this->workspace();
        $this->actingAs($other['owner'])->withSession(['landlord_id' => $other['landlord']->id])->patch(route('landlord.utilities.meters.update', $meter), ['status' => 'inactive'])->assertNotFound();
    }

    public function test_rate_resolution_prefers_unit_then_property_then_default_and_rent_generation_remains_typed(): void
    {
        $w = $this->workspace();
        $meter = UtilityMeter::create(['landlord_id' => $w['landlord']->id, 'property_id' => $w['property']->id, 'apartment_unit_id' => $w['unit']->id, 'meter_type' => 'water', 'measurement_unit' => 'm3', 'meter_identifier' => 'W-001', 'initial_reading' => 1, 'initial_reading_date' => '2026-12-01', 'status' => 'active', 'active_key' => 'active']);
        foreach ([['default', null, null, '10.0000'], ['property:'.$w['property']->id, $w['property']->id, null, '12.0000'], ['unit:'.$w['unit']->id, $w['property']->id, $w['unit']->id, '14.0000']] as [$scope, $property, $unit, $amount]) UtilityRate::create(['landlord_id' => $w['landlord']->id, 'meter_type' => 'water', 'scope_key' => $scope, 'property_id' => $property, 'apartment_unit_id' => $unit, 'rate_per_unit' => $amount, 'effective_from' => '2026-01-01', 'created_by' => $w['owner']->id]);
        $this->assertSame('14.0000', app(UtilityRateResolver::class)->forMeter($meter, Carbon::parse('2026-12-01'))->rate_per_unit);
        $lease = Lease::create(['landlord_id' => $w['landlord']->id, 'apartment_unit_id' => $w['unit']->id, 'tenant_user_id' => $w['tenant']->id, 'start_date' => '2026-01-01', 'end_date' => '2027-01-01', 'due_day' => 5, 'monthly_rent_centavos' => 1000000, 'status' => 'active']);
        app(BillingService::class)->generateMonthlyInvoices(Carbon::parse('2026-12-01'));
        $this->assertDatabaseHas('invoices', ['lease_id' => $lease->id, 'invoice_type' => 'rent', 'billing_period' => '2026-12-01']);
    }
}
