<?php

namespace App\Console\Commands;

use App\Models\ApartmentListing;
use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SeedLocalDemoData extends Command
{
    protected $signature = 'rentspace:seed-local-demo';
    protected $description = 'Create idempotent LOCAL-TEST RentSpace data in the SQLite development database.';

    public function handle(): int
    {
        if (!app()->environment('local') || DB::connection()->getDriverName() !== 'sqlite') {
            $this->error('This command is restricted to the local environment and SQLite only.');
            return self::FAILURE;
        }
        DB::transaction(function () {
            $password = Hash::make('RentSpaceTest!2026');
            $super = $this->user('superadmin@rentspace.test', 'Local Test Super Admin', 'SUPER_ADMIN', $password);
            $landlordAUser = $this->user('landlord.a@rentspace.test', 'Local Test Landlord A', 'ADMIN', $password);
            $landlordBUser = $this->user('landlord.b@rentspace.test', 'Local Test Landlord B', 'ADMIN', $password);
            $tenantA = $this->user('tenant.a@rentspace.test', 'Local Test Tenant A', 'TENANT', $password);
            $tenantB = $this->user('tenant.b@rentspace.test', 'Local Test Tenant B', 'TENANT', $password);
            $tenantC = $this->user('tenant.c@rentspace.test', 'Local Test Tenant C', 'TENANT', $password);
            $a = Landlord::firstOrCreate(['business_name' => 'LOCAL-TEST Landlord A'], ['status' => 'active', 'payment_mode' => 'sandbox']);
            $b = Landlord::firstOrCreate(['business_name' => 'LOCAL-TEST Landlord B'], ['status' => 'active', 'payment_mode' => 'sandbox']);
            foreach ([[$a, $landlordAUser, 'ADMIN'], [$a, $tenantA, 'TENANT'], [$a, $tenantB, 'TENANT'], [$b, $landlordBUser, 'ADMIN'], [$b, $tenantC, 'TENANT']] as [$landlord, $user, $role]) LandlordMembership::updateOrCreate(['landlord_id' => $landlord->id, 'user_id' => $user->id], ['membership_role' => $role, 'status' => 'active']);
            $a1 = $this->property($a, 'LOCAL-TEST Greenview Residences', '101 Demo Street', 'Quezon City');
            $a2 = $this->property($a, 'LOCAL-TEST Maple Apartments', '22 Sample Avenue', 'Manila');
            $b1 = $this->property($b, 'LOCAL-TEST Seaside Homes', '8 Test Road', 'Pasay');
            $a101 = $this->unit($a, $a1, 'A-101', 'occupied', 1500000);
            $a102 = $this->unit($a, $a1, 'A-102', 'available', 1650000);
            $a201 = $this->unit($a, $a2, 'M-201', 'occupied', 1800000);
            $b101 = $this->unit($b, $b1, 'S-101', 'occupied', 1400000);
            $b102 = $this->unit($b, $b1, 'S-102', 'available', 1550000);
            foreach ([[$a, $a102, 'LOCAL-TEST Bright one-bedroom in Quezon City'], [$b, $b102, 'LOCAL-TEST Seaside studio in Pasay']] as [$landlord, $unit, $title]) ApartmentListing::updateOrCreate(['apartment_unit_id' => $unit->id], ['landlord_id' => $landlord->id, 'title' => $title, 'description' => 'Local development demonstration listing.', 'publication_status' => 'published', 'moderated' => true]);
            $leaseA = $this->lease($a, $a101, $tenantA, 1500000);
            $leaseB = $this->lease($a, $a201, $tenantB, 1800000);
            $leaseC = $this->lease($b, $b101, $tenantC, 1400000);
            $this->invoice($a, $leaseA, 'LOCAL-TEST-A-202612', 1500000, 0, 'paid');
            $open = $this->invoice($a, $leaseB, 'LOCAL-TEST-B-202612', 1800000, 1800000, 'unpaid');
            $this->invoice($b, $leaseC, 'LOCAL-TEST-C-202612', 1400000, 1400000, 'unpaid');
            $paid = Payment::firstOrCreate(['provider_reference' => 'LOCAL-TEST-CASH-A-001'], ['landlord_id' => $a->id, 'tenant_user_id' => $tenantA->id, 'method' => 'cash', 'status' => 'paid', 'amount_centavos' => 1500000, 'currency' => 'PHP', 'paid_at' => now()]);
            DB::table('payment_allocations')->updateOrInsert(['payment_id' => $paid->id, 'invoice_id' => $this->invoice($a, $leaseA, 'LOCAL-TEST-A-202612', 1500000, 0, 'paid')->id], ['amount_centavos' => 1500000, 'created_at' => now(), 'updated_at' => now()]);
            Receipt::updateOrCreate(['payment_id' => $paid->id], ['receipt_number' => 'LOCAL-TEST-RECEIPT-A-001', 'document_path' => null]);
            MaintenanceRequest::firstOrCreate(['tenant_user_id' => $tenantB->id, 'title' => 'LOCAL-TEST Leaking faucet'], ['landlord_id' => $a->id, 'apartment_unit_id' => $a201->id, 'description' => 'Local test maintenance request.', 'category' => 'plumbing', 'priority' => 'normal', 'status' => 'submitted']);
            MaintenanceRequest::firstOrCreate(['tenant_user_id' => $tenantC->id, 'title' => 'LOCAL-TEST Window check'], ['landlord_id' => $b->id, 'apartment_unit_id' => $b101->id, 'description' => 'Local test maintenance request.', 'category' => 'general', 'priority' => 'low', 'status' => 'acknowledged']);
        });
        $this->info('LOCAL-TEST sample data is ready. Super Admin must complete MFA enrollment on first login.');
        return self::SUCCESS;
    }
    private function user(string $email, string $name, string $role, string $password): User
    {
        $user = User::where('email', $email)->first();
        if ($user) {
            $user->update(['role' => $role, 'status' => 'active']);
            return $user;
        }

        return User::create(['name' => $name, 'email' => $email, 'password' => $password, 'role' => $role, 'status' => 'active']);
    }
    private function property(Landlord $landlord, string $name, string $address, string $city): Property
    {
        return Property::firstOrCreate(['landlord_id' => $landlord->id, 'name' => $name], ['address' => $address, 'city' => $city, 'status' => 'active']);
    }
    private function unit(Landlord $landlord, Property $property, string $code, string $availability, int $rent): ApartmentUnit
    {
        return ApartmentUnit::updateOrCreate(['property_id' => $property->id, 'unit_code' => $code], ['landlord_id' => $landlord->id, 'unit_type' => 'Apartment', 'bedrooms' => 1, 'bathrooms' => 1, 'monthly_rent_centavos' => $rent, 'availability_status' => $availability, 'description' => 'LOCAL-TEST unit']);
    }
    private function lease(Landlord $landlord, ApartmentUnit $unit, User $tenant, int $rent): Lease
    {
        return Lease::firstOrCreate(['apartment_unit_id' => $unit->id, 'tenant_user_id' => $tenant->id, 'status' => 'active'], ['landlord_id' => $landlord->id, 'start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->addYear()->toDateString(), 'due_day' => 5, 'monthly_rent_centavos' => $rent]);
    }
    private function invoice(Landlord $landlord, Lease $lease, string $number, int $total, int $balance, string $status): Invoice
    {
        return Invoice::firstOrCreate(['invoice_number' => $number], ['landlord_id' => $landlord->id, 'lease_id' => $lease->id, 'billing_period' => now()->startOfMonth()->toDateString(), 'issue_date' => now()->startOfMonth()->toDateString(), 'due_date' => now()->day(5)->toDateString(), 'total_centavos' => $total, 'balance_centavos' => $balance, 'status' => $status]);
    }
}
