<?php

namespace Tests\Feature;

use App\Models\ApartmentUnit;
use App\Models\Landlord;
use App\Models\Lease;
use App\Models\Property;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BillingServiceTest extends TestCase
{
    use RefreshDatabase;
    public function test_monthly_invoice_generation_is_idempotent(): void
    {
        $landlord = Landlord::create(['business_name' => 'A', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'P', 'address' => 'A', 'city' => 'Manila']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => '1', 'monthly_rent_centavos' => 1500000]);
        Lease::create(['landlord_id' => $landlord->id, 'apartment_unit_id' => $unit->id, 'tenant_user_id' => $tenant->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1500000, 'status' => 'active']);
        $service = app(BillingService::class);
        $period = Carbon::parse('2026-05-01', 'Asia/Manila');
        $this->assertSame(1, $service->generateMonthlyInvoices($period));
        $this->assertSame(0, $service->generateMonthlyInvoices($period));
        $this->assertDatabaseHas('invoices', ['billing_period' => '2026-05-01', 'total_centavos' => 1500000, 'balance_centavos' => 1500000]);
    }
}
