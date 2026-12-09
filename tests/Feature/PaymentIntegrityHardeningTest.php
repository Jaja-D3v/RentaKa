<?php

namespace Tests\Feature;

use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PaymentIntegrityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_webhook_currency_mismatch_creates_discrepancy_without_settlement(): void
    {
        config()->set('services.paymongo.webhook_secret', 'integrity-secret');
        config()->set('services.paymongo.live_mode', false);
        $landlord = Landlord::create(['business_name' => 'Payments', 'status' => 'active']);
        $tenant = User::factory()->create(['role' => 'TENANT', 'status' => 'active']);
        $property = Property::create(['landlord_id' => $landlord->id, 'name' => 'P', 'address' => '1', 'city' => 'Manila']);
        $unit = ApartmentUnit::create(['landlord_id' => $landlord->id, 'property_id' => $property->id, 'unit_code' => 'U', 'monthly_rent_centavos' => 100000, 'availability_status' => 'occupied']);
        $lease = Lease::create(['landlord_id' => $landlord->id, 'apartment_unit_id' => $unit->id, 'tenant_user_id' => $tenant->id, 'start_date' => '2026-01-01', 'end_date' => '2027-01-01', 'due_day' => 5, 'monthly_rent_centavos' => 100000, 'status' => 'active']);
        $invoice = Invoice::create(['landlord_id' => $landlord->id, 'lease_id' => $lease->id, 'invoice_number' => 'PAY-CURRENCY-1', 'billing_period' => '2026-12-01', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-05', 'total_centavos' => 100000, 'balance_centavos' => 100000, 'status' => 'unpaid']);
        $payment = Payment::create(['landlord_id' => $landlord->id, 'tenant_user_id' => $tenant->id, 'method' => 'gcash', 'status' => 'pending', 'amount_centavos' => 100000, 'currency' => 'PHP', 'provider_reference' => 'RS-PAY-CURRENCY']);
        DB::table('payment_allocations')->insert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'amount_centavos' => 0, 'created_at' => now(), 'updated_at' => now()]);
        $payload = json_encode(['data' => ['id' => 'evt-currency', 'attributes' => ['type' => 'checkout_session.payment.paid', 'data' => ['id' => 'cs-local', 'attributes' => ['reference_number' => 'RS-PAY-CURRENCY', 'payment_intent' => ['attributes' => ['amount' => 100000, 'currency' => 'USD']]]]]]]);
        $time = (string)time();
        $signature = hash_hmac('sha256', $time . '.' . $payload, 'integrity-secret');
        $this->call('POST', '/webhooks/paymongo', [], [], [], ['HTTP_PAYMONGO-SIGNATURE' => 't=' . $time . ',te=' . $signature, 'CONTENT_TYPE' => 'application/json'], $payload)->assertOk();
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'failed']);
        $this->assertDatabaseHas('payment_discrepancies', ['payment_id' => $payment->id, 'type' => 'currency_mismatch']);
        $this->assertDatabaseHas('invoices', ['id' => $invoice->id, 'balance_centavos' => 100000, 'status' => 'unpaid']);
    }
}
