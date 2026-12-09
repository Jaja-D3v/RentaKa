<?php

namespace Tests\Feature;

use App\Models\ApartmentListing;
use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PhaseFourVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function workspace(string $name = 'Workspace A'): array
    {
        $landlord = Landlord::create(['business_name' => $name, 'status' => 'active', 'payment_mode' => 'sandbox']);
        $owner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $owner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $tenant->id, 'membership_role' => 'TENANT', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Verified Property', 'address' => '1 Test Street', 'city' => 'Manila', 'status' => 'active']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'T-101', 'unit_type' => 'Apartment', 'bedrooms' => 1, 'bathrooms' => 1, 'monthly_rent_centavos' => 1500000, 'availability_status' => 'available']);
        return compact('landlord', 'owner', 'tenant', 'property', 'unit');
    }

    public function test_public_visitor_only_sees_published_moderated_available_listing(): void
    {
        $w = $this->workspace();
        ApartmentListing::create(['landlord_id' => $w['landlord']->id, 'apartment_unit_id' => $w['unit']->id, 'title' => 'Visible listing', 'publication_status' => 'published', 'moderated' => true]);

        $this->get('/')->assertOk()->assertSee('Visible listing');
        $this->get(route('listings.show', 1))->assertOk();

        $w['unit']->update(['availability_status' => 'occupied']);
        $this->get(route('listings.show', 1))->assertNotFound();
    }

    public function test_landlord_can_create_property_unit_and_activate_lease(): void
    {
        $w = $this->workspace();
        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])->post('/landlord/properties', [
            'name' => '<script>alert(1)</script>',
            'address' => '2 Test Street',
            'city' => 'Quezon City',
            'latitude' => 14.6760,
            'longitude' => 121.0437,
            'location_confirmed' => 1,
            'landlord_id' => 999999,
        ])->assertRedirect();

        $property = Property::where('name', '<script>alert(1)</script>')->firstOrFail();
        $this->assertSame($w['landlord']->id, $property->landlord_id);

        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])
            ->get('/landlord/properties')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])
            ->post('/landlord/properties/' . $property->id . '/units', [
                'unit_code' => 'U-202',
                'monthly_rent' => 18000,
                'bedrooms' => 2,
            ])->assertRedirect();

        $unit = ApartmentUnit::where('unit_code', 'U-202')->firstOrFail();
        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])
            ->post('/landlord/leases', [
                'tenant_user_id' => $w['tenant']->id,
                'apartment_unit_id' => $unit->id,
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
                'due_day' => 5,
                'monthly_rent' => 18000,
            ])->assertRedirect();

        $this->assertDatabaseHas('leases', ['tenant_user_id' => $w['tenant']->id, 'apartment_unit_id' => $unit->id, 'status' => 'active']);
        $this->assertDatabaseHas('apartment_units', ['id' => $unit->id, 'availability_status' => 'occupied']);
    }

    public function test_tenant_cash_request_is_idempotent_confirmable_and_creates_receipt(): void
    {
        $w = $this->workspace();
        $lease = Lease::create(['landlord_id' => $w['landlord']->id, 'apartment_unit_id' => $w['unit']->id, 'tenant_user_id' => $w['tenant']->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1500000, 'status' => 'active']);
        $invoice = Invoice::create(['landlord_id' => $w['landlord']->id, 'lease_id' => $lease->id, 'invoice_number' => 'PHASE4-CASH-001', 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 1500000, 'balance_centavos' => 1500000, 'status' => 'unpaid']);

        $this->actingAs($w['tenant'])->withSession(['landlord_id' => $w['landlord']->id])
            ->post(route('tenant.invoices.cash', $invoice))->assertRedirect();
        $this->actingAs($w['tenant'])->withSession(['landlord_id' => $w['landlord']->id])
            ->post(route('tenant.invoices.cash', $invoice))->assertStatus(422);

        $payment = Payment::where('method', 'cash')->where('tenant_user_id', $w['tenant']->id)->firstOrFail();
        $this->assertDatabaseHas('payment_allocations', ['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'amount_centavos' => 0]);

        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])
            ->post(route('landlord.payments.confirm', $payment), ['invoice_id' => $invoice->id, 'amount' => 15000])
            ->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid', 'amount_centavos' => 1500000]);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'status' => 'paid', 'balance_centavos' => 0]);
        $this->assertDatabaseHas('receipts', ['payment_id' => $payment->id]);
    }

    public function test_landlord_cannot_confirm_another_tenants_invoice_or_payment(): void
    {
        $w = $this->workspace();
        $other = $this->workspace('Workspace B');
        $lease = Lease::create(['landlord_id' => $w['landlord']->id, 'apartment_unit_id' => $w['unit']->id, 'tenant_user_id' => $w['tenant']->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1500000, 'status' => 'active']);
        $invoice = Invoice::create(['landlord_id' => $w['landlord']->id, 'lease_id' => $lease->id, 'invoice_number' => 'PHASE4-IDOR-001', 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 1500000, 'balance_centavos' => 1500000, 'status' => 'unpaid']);
        $payment = Payment::create(['landlord_id' => $w['landlord']->id, 'tenant_user_id' => $w['tenant']->id, 'method' => 'cash', 'status' => 'pending', 'amount_centavos' => 1500000]);
        DB::table('payment_allocations')->insert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'amount_centavos' => 0, 'created_at' => now(), 'updated_at' => now()]);

        $this->actingAs($other['owner'])->withSession(['landlord_id' => $other['landlord']->id])
            ->post(route('landlord.payments.confirm', $payment), ['invoice_id' => $invoice->id, 'amount' => 15000])
            ->assertNotFound();
    }

    public function test_maintenance_request_creation_and_landlord_handling_are_workspace_scoped(): void
    {
        $w = $this->workspace();
        $lease = Lease::create(['landlord_id' => $w['landlord']->id, 'apartment_unit_id' => $w['unit']->id, 'tenant_user_id' => $w['tenant']->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1500000, 'status' => 'active']);

        $this->actingAs($w['tenant'])->withSession(['landlord_id' => $w['landlord']->id])
            ->post('/maintenance', ['title' => 'Leaking tap', 'description' => 'The tap leaks.', 'category' => 'plumbing', 'priority' => 'high'])
            ->assertRedirect();
        $request = MaintenanceRequest::where('tenant_user_id', $w['tenant']->id)->firstOrFail();
        $this->assertDatabaseHas('maintenance_requests', ['id' => $request->id, 'landlord_id' => $w['landlord']->id, 'status' => 'submitted']);

        $this->actingAs($w['owner'])->withSession(['landlord_id' => $w['landlord']->id])
            ->patch(route('landlord.maintenance.update', $request), ['status' => 'resolved', 'landlord_response' => 'Fixed.', 'resolution_notes' => 'Replaced washer.'])
            ->assertRedirect();
        $this->assertDatabaseHas('maintenance_requests', ['id' => $request->id, 'status' => 'resolved']);
    }

    public function test_webhook_requires_signature_rejects_replay_and_accepts_matching_payment_once(): void
    {
        config()->set('services.paymongo.webhook_secret', 'phase4-secret');
        config()->set('services.paymongo.live_mode', false);
        $w = $this->workspace();
        $lease = Lease::create(['landlord_id' => $w['landlord']->id, 'apartment_unit_id' => $w['unit']->id, 'tenant_user_id' => $w['tenant']->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1500000, 'status' => 'active']);
        $invoice = Invoice::create(['landlord_id' => $w['landlord']->id, 'lease_id' => $lease->id, 'invoice_number' => 'PHASE4-WEBHOOK-001', 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 1500000, 'balance_centavos' => 1500000, 'status' => 'unpaid']);
        $payment = Payment::create(['landlord_id' => $w['landlord']->id, 'tenant_user_id' => $w['tenant']->id, 'method' => 'gcash', 'status' => 'pending', 'amount_centavos' => 1500000, 'provider_reference' => 'RS-PAY-PHASE4']);
        DB::table('payment_allocations')->insert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'amount_centavos' => 0, 'created_at' => now(), 'updated_at' => now()]);
        $payloadData = [
            'data' => [
                'id' => 'evt_phase4',
                'attributes' => [
                    'type' => 'checkout_session.payment.paid',
                    'data' => [
                        'attributes' => [
                            'reference_number' => 'RS-PAY-PHASE4',
                            'payment_intent' => [
                                'attributes' => ['amount' => 1500000],
                            ],
                        ],
                    ],
                ],
            ],
        ];
        $payload = json_encode($payloadData);
        $timestamp = (string) time();
        $signature = hash_hmac('sha256', $timestamp . '.' . $payload, 'phase4-secret');

        $this->post('/webhooks/paymongo', [], ['HTTP_PAYMONGO-SIGNATURE' => 't=' . $timestamp . ',te=bad'])->assertStatus(401);
        $this->call('POST', '/webhooks/paymongo', [], [], [], ['HTTP_PAYMONGO-SIGNATURE' => 't=' . $timestamp . ',te=' . $signature, 'CONTENT_TYPE' => 'application/json'], $payload)->assertOk();
        $this->call('POST', '/webhooks/paymongo', [], [], [], ['HTTP_PAYMONGO-SIGNATURE' => 't=' . $timestamp . ',te=' . $signature, 'CONTENT_TYPE' => 'application/json'], $payload)->assertOk();

        $this->assertDatabaseCount('payment_webhook_events', 1);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
        $this->assertDatabaseCount('receipts', 1);
    }

    public function test_mfa_endpoints_are_throttled_and_logout_invalidates_session(): void
    {
        $user = User::factory()->create(['role' => 'TENANT', 'status' => 'active', 'mfa_secret' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', 'mfa_confirmed_at' => now()]);
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $response = $this->actingAs($user)->withSession(['mfa_verified_user_id' => $user->id])
                ->post(route('mfa.verify'), ['code' => 'invalid']);
            if ($attempt < 5) $response->assertSessionHasErrors('code');
        }
        $this->actingAs($user)->withSession(['mfa_verified_user_id' => $user->id])
            ->post(route('mfa.verify'), ['code' => 'invalid'])
            ->assertStatus(429);

        $this->actingAs($user)->post(route('logout'))->assertRedirect('/');
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_landlord_registration_is_pending_and_invitation_activation_is_single_use(): void
    {
        $this->post('/landlords/register', [
            'name' => 'Pending Landlord',
            'email' => 'pending.phase4@rentspace.test',
            'password' => 'RentSpaceTest!2026',
            'password_confirmation' => 'RentSpaceTest!2026',
            'business_name' => 'Pending Test Workspace',
        ])->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['email' => 'pending.phase4@rentspace.test', 'role' => 'ADMIN', 'status' => 'pending']);

        $landlord = Landlord::create(['business_name' => 'Invitation Workspace', 'status' => 'active', 'payment_mode' => 'sandbox']);
        $inviter = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $inviter->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $response = $this->actingAs($inviter)->withSession(['landlord_id' => $landlord->id])
            ->post(route('landlord.tenant-invitations.store'), ['email' => 'invitee.phase4@rentspace.test']);
        $response->assertRedirect();
        $message = $response->getSession()->get('status');
        $this->assertMatchesRegularExpression('/\\/invitations\\/([A-Za-z0-9]+)/', $message, 'The invitation response should expose a one-time acceptance link.');
        preg_match('/\\/invitations\\/([A-Za-z0-9]+)/', $message, $matches);
        $token = $matches[1];

        foreach (DB::table('user_invitations')->get() as $record) {
            $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $record->token_hash);
        }
        $this->assertDatabaseHas('user_invitations', ['email' => 'invitee.phase4@rentspace.test', 'used_at' => null]);
        $this->post(route('invitations.accept', ['token' => $token]), [
            'name' => 'Invited Tenant',
            'password' => 'InvitePass!2026',
            'password_confirmation' => 'InvitePass!2026',
        ])->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['email' => 'invitee.phase4@rentspace.test', 'role' => 'TENANT', 'status' => 'active']);
        $this->assertDatabaseHas('landlord_memberships', ['landlord_id' => $landlord->id, 'membership_role' => 'TENANT', 'status' => 'active']);
        $this->post(route('invitations.accept', ['token' => $token]), [
            'name' => 'Invited Tenant',
            'password' => 'InvitePass!2026',
            'password_confirmation' => 'InvitePass!2026',
        ])->assertNotFound();
    }
}
