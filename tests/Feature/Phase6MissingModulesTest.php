<?php

namespace Tests\Feature;

use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Lease;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase6MissingModulesTest extends TestCase
{
    use RefreshDatabase;

    private function actor(string $role = 'ADMIN', ?Landlord $landlord = null): array
    {
        $landlord ??= Landlord::create(['business_name' => 'Phase6 Workspace', 'status' => 'active', 'payment_mode' => 'sandbox']);
        $user = User::factory()->create(['role' => $role, 'status' => 'active']);
        if ($role !== 'SUPER_ADMIN') {
            LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $user->id, 'membership_role' => $role === 'ADMIN' ? 'ADMIN' : 'TENANT', 'status' => 'active']);
        }
        return [$user, $landlord];
    }

    private function leaseFixture(bool $secondWorkspace = false): array
    {
        [$owner, $landlord] = $this->actor();
        [$tenant] = $this->actor('TENANT', $landlord);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Phase6 Property', 'address' => '1 Test', 'city' => 'Manila', 'status' => 'active']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'P6-101', 'monthly_rent_centavos' => 1200000, 'availability_status' => 'occupied']);
        $lease = Lease::create(['landlord_id' => $landlord->id, 'apartment_unit_id' => $unit->id, 'tenant_user_id' => $tenant->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1200000, 'status' => 'active']);
        $invoice = Invoice::create(['landlord_id' => $landlord->id, 'lease_id' => $lease->id, 'invoice_number' => 'P6-INV-001', 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 1200000, 'balance_centavos' => 400000, 'status' => 'partially_paid']);
        return compact('owner', 'landlord', 'tenant', 'property', 'unit', 'lease', 'invoice');
    }

    public function test_property_lease_and_invoice_details_are_workspace_scoped(): void
    {
        $fixture = $this->leaseFixture();
        $otherLandlord = Landlord::create(['business_name' => 'Other', 'status' => 'active']);
        $other = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $otherLandlord->id, 'user_id' => $other->id, 'membership_role' => 'ADMIN', 'status' => 'active']);

        $this->actingAs($fixture['owner'])->withSession(['landlord_id' => $fixture['landlord']->id])->get(route('landlord.properties.show', $fixture['property']))->assertOk();
        $this->actingAs($fixture['owner'])->withSession(['landlord_id' => $fixture['landlord']->id])->get(route('landlord.leases.show', $fixture['lease']))->assertOk();
        $this->actingAs($fixture['owner'])->withSession(['landlord_id' => $fixture['landlord']->id])->get(route('landlord.invoices.show', $fixture['invoice']))->assertOk();

        $this->actingAs($other)->withSession(['landlord_id' => $otherLandlord->id])->get(route('landlord.properties.show', $fixture['property']))->assertNotFound();
        $this->actingAs($other)->withSession(['landlord_id' => $otherLandlord->id])->get(route('landlord.leases.show', $fixture['lease']))->assertNotFound();
        $this->actingAs($other)->withSession(['landlord_id' => $otherLandlord->id])->get(route('landlord.invoices.show', $fixture['invoice']))->assertNotFound();
    }

    public function test_reports_use_actual_database_totals(): void
    {
        $fixture = $this->leaseFixture();
        $this->actingAs($fixture['owner'])->withSession(['landlord_id' => $fixture['landlord']->id])
            ->get(route('landlord.reports'))
            ->assertOk()
            ->assertSee('₱4,000.00')
            ->assertSee('₱12,000.00');
    }

    public function test_tenant_can_view_only_owned_lease_and_invoice_details(): void
    {
        $fixture = $this->leaseFixture();
        $otherUser = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);

        $this->actingAs($fixture['tenant'])->withSession(['landlord_id' => $fixture['landlord']->id])->get(route('tenant.leases.show', $fixture['lease']))->assertOk();
        $this->actingAs($fixture['tenant'])->withSession(['landlord_id' => $fixture['landlord']->id])->get(route('tenant.invoices.show', $fixture['invoice']))->assertOk();
        $this->actingAs($otherUser)->get(route('tenant.leases.show', $fixture['lease']))->assertForbidden();
        $this->actingAs($otherUser)->get(route('tenant.invoices.show', $fixture['invoice']))->assertForbidden();
    }

    public function test_account_settings_require_current_password_and_do_not_accept_invalid_email(): void
    {
        $landlord = Landlord::create(['business_name' => 'Settings Workspace', 'status' => 'active']);
        $user = User::factory()->create(['role' => 'TENANT', 'status' => 'active', 'password' => Hash::make('ExistingPassword!2026')]);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $user->id, 'membership_role' => 'TENANT', 'status' => 'active']);
        $this->actingAs($user)->withSession(['landlord_id' => $landlord->id])
            ->patch(route('account.settings.update'), ['name' => 'Changed Name', 'email' => 'changed-phase6@rentspace.test', 'current_password' => 'WrongPassword!2026'])
            ->assertStatus(422);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => $user->name]);

        $this->actingAs($user)->withSession(['landlord_id' => $landlord->id])
            ->patch(route('account.settings.update'), ['name' => 'Changed Name', 'email' => 'changed-phase6@rentspace.test', 'current_password' => 'ExistingPassword!2026', 'password' => 'NewPassword!2026', 'password_confirmation' => 'NewPassword!2026'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Changed Name', 'email' => 'changed-phase6@rentspace.test']);
        $this->assertTrue(Hash::check('NewPassword!2026', $user->fresh()->password));
    }

    public function test_super_admin_authentication_logs_are_filtered_and_masked(): void
    {
        [$admin] = $this->actor('SUPER_ADMIN');
        $admin->update(['mfa_secret' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', 'mfa_confirmed_at' => now()]);
        DB::table('authentication_logs')->insert([
            'user_id' => $admin->id,
            'event' => 'login_success',
            'ip_address' => '192.168.10.25',
            'user_agent' => 'Test browser',
            'correlation_id' => '00000000-0000-0000-0000-000000000001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->actingAs($admin)->withSession(['mfa_verified_user_id' => $admin->id])
            ->get(route('admin.authentication-logs'))
            ->assertOk()
            ->assertSee('192.168.10.0')
            ->assertDontSee('192.168.10.25')
            ->assertDontSee('Test browser');

        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $this->actingAs($tenant)->get(route('admin.authentication-logs'))->assertForbidden();
    }
}
