<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_is_local_sqlite_only_idempotent_and_preserves_passwords(): void
    {
        $this->app->detectEnvironment(fn() => 'local');

        $existingPassword = Hash::make('ExistingPassword!2026');
        $tenant = User::factory()->create([
            'name' => 'Existing Tenant',
            'email' => 'tenant.a@rentspace.test',
            'password' => $existingPassword,
            'role' => 'TENANT',
            'status' => 'active',
        ]);

        $this->artisan('rentspace:seed-local-demo')->assertExitCode(0);
        $this->artisan('rentspace:seed-local-demo')->assertExitCode(0);

        $this->assertSame(6, User::whereIn('email', [
            'superadmin@rentspace.test',
            'landlord.a@rentspace.test',
            'landlord.b@rentspace.test',
            'tenant.a@rentspace.test',
            'tenant.b@rentspace.test',
            'tenant.c@rentspace.test',
        ])->count());
        $this->assertTrue(Hash::check('ExistingPassword!2026', $tenant->fresh()->password));
        $this->assertDatabaseHas('users', ['email' => 'superadmin@rentspace.test', 'role' => 'SUPER_ADMIN', 'status' => 'active']);
        $this->assertNull(User::where('email', 'superadmin@rentspace.test')->first()->mfa_confirmed_at);
        $this->assertDatabaseCount('landlords', 2);
        $this->assertDatabaseCount('properties', 3);
        $this->assertDatabaseCount('apartment_units', 5);
        $this->assertDatabaseCount('leases', 3);
        $this->assertDatabaseCount('invoices', 3);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseCount('receipts', 1);
        $this->assertDatabaseHas('payments', [
            'provider_reference' => 'LOCAL-TEST-CASH-A-001',
            'method' => 'cash',
            'status' => 'paid',
            'currency' => 'PHP',
        ]);
        $this->assertDatabaseHas('receipts', ['receipt_number' => 'LOCAL-TEST-RECEIPT-A-001']);
        $this->assertSame(0, Invoice::where('invoice_number', 'LOCAL-TEST-A-202612')->value('balance_centavos'));
        $this->assertNotNull(Payment::where('provider_reference', 'LOCAL-TEST-CASH-A-001')->first()->paid_at);
        $this->assertNotNull(Receipt::where('receipt_number', 'LOCAL-TEST-RECEIPT-A-001')->first());
    }

    public function test_demo_seeder_refuses_production_environment(): void
    {
        $this->app->detectEnvironment(fn() => 'production');

        $this->artisan('rentspace:seed-local-demo')
            ->expectsOutput('This command is restricted to the local environment and SQLite only.')
            ->assertExitCode(1);
    }

    public function test_login_route_is_rate_limited_per_ip_and_email(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => 'rate-limit@rentspace.test',
                'password' => 'not-the-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'rate-limit@rentspace.test',
            'password' => 'not-the-password',
        ])->assertStatus(429);
    }

    public function test_login_returns_compact_json_responses_for_ajax_requests(): void
    {
        $user = User::factory()->create([
            'email' => 'ajax-login@rentspace.test',
            'password' => Hash::make('RentSpaceTest!2026'),
            'role' => 'TENANT',
            'status' => 'active',
        ]);

        $this->postJson(route('login'), [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])->assertUnprocessable()
            ->assertJsonPath('message', 'Invalid username or password.');

        $this->postJson(route('login'), [
            'email' => $user->email,
            'password' => 'RentSpaceTest!2026',
            'remember' => 1,
        ])->assertOk()
            ->assertJsonPath('redirect', route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
