<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayMongoWebhookController extends Controller
{
    public function __invoke(Request $r, PaymentService $payments)
    {
        $raw = $r->getContent();
        $secret = config('services.paymongo.webhook_secret');
        $parts = [];
        foreach (explode(',', $r->header('Paymongo-Signature', '')) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);
            $parts[$key] = $value;
        }
        $timestamp = $parts['t'] ?? null;
        $signature = $parts[config('services.paymongo.live_mode') ? 'li' : 'te'] ?? null;
        $expected = $timestamp && $secret ? hash_hmac('sha256', $timestamp . '.' . $raw, $secret) : null;
        abort_unless($signature && $expected && hash_equals($expected, $signature) && abs(time() - (int)$timestamp) < 300, 401, 'Invalid webhook signature.');
        $payload = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        $eventId = data_get($payload, 'data.id');
        $type = data_get($payload, 'data.attributes.type');
        abort_unless($eventId && $type, 422);
        $inserted = DB::table('payment_webhook_events')->insertOrIgnore(['provider_event_id' => $eventId, 'event_type' => $type, 'payload' => json_encode($payload), 'created_at' => now(), 'updated_at' => now()]);
        if (!$inserted) return response()->json(['received' => true]);
        if ($type === 'checkout_session.payment.paid') {
            $reference = data_get($payload, 'data.attributes.data.attributes.reference_number') ?? data_get($payload, 'data.attributes.data.reference_number');
            $amount = (int)(data_get($payload, 'data.attributes.data.attributes.payment_intent.attributes.amount') ?? data_get($payload, 'data.attributes.data.attributes.line_items.0.amount', 0));
            $currency = strtoupper((string) (data_get($payload, 'data.attributes.data.attributes.payment_intent.attributes.currency') ?? data_get($payload, 'data.attributes.data.attributes.payments.0.currency') ?? data_get($payload, 'data.attributes.data.attributes.line_items.0.currency', 'PHP')));
            $checkoutSessionId = data_get($payload, 'data.attributes.data.id');
            $payment = Payment::where('provider_reference', $reference)->where('method', 'gcash')->first();
            if ($payment && $payment->status === 'pending' && $amount === $payment->amount_centavos && $currency === $payment->currency && (!$payment->checkout_session_id || !$checkoutSessionId || $payment->checkout_session_id === $checkoutSessionId)) {
                $invoiceId = DB::table('payment_allocations')->where('payment_id', $payment->id)->value('invoice_id');
                $invoice = Invoice::find($invoiceId);
                if ($invoice && $invoice->lease->tenant_user_id === $payment->tenant_user_id) $payments->confirm($payment, $invoice, $amount, 0);
            } elseif ($payment) {
                DB::table('payment_discrepancies')->insert(['payment_id' => $payment->id, 'type' => $currency !== $payment->currency ? 'currency_mismatch' : ($amount !== $payment->amount_centavos ? 'amount_mismatch' : 'checkout_session_mismatch'), 'status' => 'open', 'details' => 'Verified provider event did not match the pending local payment.', 'created_at' => now(), 'updated_at' => now()]);
                $payments->markFailed($payment, 'Verified provider payment did not match the expected checkout details.');
            }
        }
        $reference = data_get($payload, 'data.attributes.data.attributes.reference_number')
            ?? data_get($payload, 'data.attributes.data.reference_number')
            ?? data_get($payload, 'data.attributes.reference_number');
        $payment = $reference ? Payment::where('provider_reference', $reference)->where('method', 'gcash')->first() : null;
        if ($payment) {
            if (str_contains(strtolower($type), 'failed') || str_contains(strtolower($type), 'cancelled') || str_contains(strtolower($type), 'expired')) {
                $payments->markFailed($payment, 'GCash checkout ended without confirmed payment.');
            } elseif (str_contains(strtolower($type), 'reversed') || str_contains(strtolower($type), 'refund')) {
                $payments->reverse($payment, 'GCash payment was reversed or refunded.');
            }
        }
        DB::table('payment_webhook_events')->where('provider_event_id', $eventId)->update(['status' => 'processed', 'processed_at' => now(), 'updated_at' => now()]);
        return response()->json(['received' => true]);
    }
}
