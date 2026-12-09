<?php

namespace Tests\Feature;

use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\Lease;
use App\Models\Property;
use App\Models\User;
use App\Services\InvoiceStatusService;
use App\Services\RentalLifecycleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RentalLifecycleAutomationTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): array
    {
        $landlord = Landlord::create(['business_name' => 'Lifecycle', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Lifecycle Property', 'address' => '1 Test', 'city' => 'Manila']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'L-1', 'monthly_rent_centavos' => 1000000, 'availability_status' => 'available']);
        return compact('landlord', 'tenant', 'unit');
    }

    public function test_lifecycle_activates_pending_expires_old_leases_and_syncs_occupancy(): void
    {
        $f = $this->fixture();
        $pending = Lease::create(['landlord_id' => $f['landlord']->id, 'apartment_unit_id' => $f['unit']->id, 'tenant_user_id' => $f['tenant']->id, 'start_date' => '2026-12-01', 'end_date' => '2027-11-30', 'due_day' => 5, 'monthly_rent_centavos' => 1000000, 'status' => 'pending']);
        app(RentalLifecycleService::class)->reconcile(Carbon::parse('2026-12-09', 'Asia/Manila'));
        $this->assertDatabaseHas('leases', ['id' => $pending->id, 'status' => 'active']);
        $this->assertDatabaseHas('apartment_units', ['id' => $f['unit']->id, 'availability_status' => 'occupied']);
        app(RentalLifecycleService::class)->reconcile(Carbon::parse('2027-12-01', 'Asia/Manila'));
        $this->assertDatabaseHas('leases', ['id' => $pending->id, 'status' => 'expired']);
        $this->assertDatabaseHas('apartment_units', ['id' => $f['unit']->id, 'availability_status' => 'available']);
    }

    public function test_only_outstanding_past_due_invoices_become_overdue_and_reruns_are_safe(): void
    {
        $f = $this->fixture();
        $lease = Lease::create(['landlord_id' => $f['landlord']->id, 'apartment_unit_id' => $f['unit']->id, 'tenant_user_id' => $f['tenant']->id, 'start_date' => '2026-01-01', 'end_date' => '2027-01-01', 'due_day' => 5, 'monthly_rent_centavos' => 1000000, 'status' => 'active']);
        Invoice::create(['landlord_id' => $f['landlord']->id, 'lease_id' => $lease->id, 'invoice_number' => 'OVERDUE-1', 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 1000000, 'balance_centavos' => 1000000, 'status' => 'unpaid']);
        Invoice::create(['landlord_id' => $f['landlord']->id, 'lease_id' => $lease->id, 'invoice_number' => 'PAID-1', 'billing_period' => '2026-11-01', 'issue_date' => '2026-11-01', 'due_date' => '2026-11-05', 'total_centavos' => 1000000, 'balance_centavos' => 0, 'status' => 'paid']);
        $service = app(InvoiceStatusService::class);
        $this->assertSame(1, $service->markOverdue(Carbon::parse('2026-12-09', 'Asia/Manila')));
        $this->assertSame(0, $service->markOverdue(Carbon::parse('2026-12-09', 'Asia/Manila')));
        $this->assertDatabaseHas('invoices', ['invoice_number' => 'OVERDUE-1', 'status' => 'overdue']);
        $this->assertDatabaseHas('invoices', ['invoice_number' => 'PAID-1', 'status' => 'paid']);
    }
}
