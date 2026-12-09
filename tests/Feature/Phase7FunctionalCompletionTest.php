<?php

namespace Tests\Feature;

use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\LandlordMembership;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase7FunctionalCompletionTest extends TestCase
{
    use RefreshDatabase;

    private static int $fixtureSequence = 0;

    private function fixture(): array
    {
        self::$fixtureSequence++;
        $suffix = str_pad((string) self::$fixtureSequence, 3, '0', STR_PAD_LEFT);
        $landlord = Landlord::create(['business_name' => 'Phase7 Workspace', 'status' => 'active']);
        $owner = User::factory()->create(['role' => 'ADMIN', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $owner->id, 'membership_role' => 'ADMIN', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        LandlordMembership::create(['landlord_id' => $landlord->id, 'user_id' => $tenant->id, 'membership_role' => 'TENANT', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'Phase7 Property', 'address' => '1 Test', 'city' => 'Manila']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'P7-101', 'monthly_rent_centavos' => 1200000, 'availability_status' => 'occupied']);
        $lease = Lease::create(['landlord_id' => $landlord->id, 'apartment_unit_id' => $unit->id, 'tenant_user_id' => $tenant->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31', 'due_day' => 5, 'monthly_rent_centavos' => 1200000, 'status' => 'active']);
        $invoice = Invoice::create(['landlord_id' => $landlord->id, 'lease_id' => $lease->id, 'invoice_number' => 'P7-INV-' . $suffix, 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 1200000, 'balance_centavos' => 0, 'status' => 'paid']);
        $payment = Payment::create(['landlord_id' => $landlord->id, 'tenant_user_id' => $tenant->id, 'method' => 'cash', 'status' => 'paid', 'amount_centavos' => 1200000, 'provider_reference' => 'P7-CASH-' . $suffix, 'paid_at' => now()]);
        DB::table('payment_allocations')->insert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'amount_centavos' => 1200000, 'created_at' => now(), 'updated_at' => now()]);
        $receipt = Receipt::create(['payment_id' => $payment->id, 'receipt_number' => 'P7-RCP-' . $suffix]);
        return compact('landlord', 'owner', 'tenant', 'property', 'unit', 'lease', 'invoice', 'payment', 'receipt');
    }

    public function test_confirmed_receipt_pdf_is_owner_and_workspace_scoped(): void
    {
        $f = $this->fixture();
        $this->actingAs($f['tenant'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('receipts.tenant.download', $f['receipt']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.receipts.landlord.download', $f['receipt']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $otherTenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $this->actingAs($otherTenant)->get(route('receipts.tenant.download', $f['receipt']))->assertForbidden();

        $f['payment']->update(['status' => 'pending']);
        $this->actingAs($f['tenant'])->get(route('receipts.tenant.download', $f['receipt']))->assertNotFound();
    }

    public function test_landlord_tenant_directory_is_searchable_and_workspace_scoped(): void
    {
        $f = $this->fixture();
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.tenants') . '?q=' . $f['tenant']->email)
            ->assertOk()
            ->assertSee($f['tenant']->email);
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.tenants.show', $f['tenant']))
            ->assertOk();
        $other = $this->fixture();
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.tenants.show', $other['tenant']))
            ->assertNotFound();
    }

    public function test_report_export_is_workspace_scoped_and_formula_safe(): void
    {
        $f = $this->fixture();
        $f['property']->update(['name' => '=HYPERLINK("bad")']);
        $response = $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.reports.export'));
        $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString("'=HYPERLINK", $response->streamedContent());

        $other = $this->fixture();
        $this->actingAs($f['owner'])->withSession(['landlord_id' => $f['landlord']->id])
            ->get(route('landlord.reports.export', ['property_id' => $other['property']->id]))
            ->assertNotFound();
    }

    public function test_notification_center_enforces_user_ownership_and_read_status(): void
    {
        $f = $this->fixture();
        $notification = $f['tenant']->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'RentSpace\\Notifications\\PaymentConfirmed',
            'data' => json_encode(['title' => 'Payment confirmed', 'body' => 'Test payment.']),
        ]);
        $this->actingAs($f['tenant'])->get(route('notifications'))->assertOk()->assertSee('Payment confirmed');
        $this->actingAs($f['tenant'])->patch(route('notifications.read', $notification->id))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
        $other = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $this->actingAs($other)->patch(route('notifications.read', $notification->id))->assertForbidden();
    }

    public function test_gcash_webhook_failed_expired_and_reversed_states_are_not_paid(): void
    {
        $f = $this->fixture();
        $f['payment']->update(['method' => 'gcash', 'status' => 'pending', 'amount_centavos' => 1200000, 'provider_reference' => 'RS-PAY-P7']);
        config()->set('services.paymongo.webhook_secret', 'phase7-secret');
        config()->set('services.paymongo.live_mode', false);
        $events = [
            'evt_failed' => 'checkout_session.payment.failed',
            'evt_expired' => 'checkout_session.expired',
            'evt_reversed' => 'checkout_session.payment.reversed',
        ];
        foreach ($events as $id => $type) {
            $payload = json_encode(['data' => ['id' => $id, 'attributes' => ['type' => $type, 'reference_number' => 'RS-PAY-P7']]]);
            $timestamp = (string) time();
            $signature = hash_hmac('sha256', $timestamp . '.' . $payload, 'phase7-secret');
            $this->call('POST', '/webhooks/paymongo', [], [], [], ['HTTP_PAYMONGO-SIGNATURE' => 't=' . $timestamp . ',te=' . $signature, 'CONTENT_TYPE' => 'application/json'], $payload)->assertOk();
        }
        $this->assertDatabaseCount('payment_webhook_events', 3);
        $this->assertContains($f['payment']->fresh()->status, ['failed', 'reversed']);
    }
}
