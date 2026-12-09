<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Payments\PayMongoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class GcashCheckoutController extends Controller
{
    public function store(Request $r, Invoice $invoice, PayMongoService $paymongo)
    {
        abort_unless($invoice->lease->tenant_user_id === $r->user()->id && $invoice->balance_centavos > 0 && in_array($invoice->status, ['unpaid', 'partially_paid', 'overdue']), 404);
        try {
            $payment = DB::transaction(function () use ($invoice, $r) {
                $locked = Invoice::lockForUpdate()->findOrFail($invoice->id);
                abort_if(Payment::where('tenant_user_id', $r->user()->id)->where('status', 'pending')->where('method', 'gcash')->whereHas('allocations', fn($q) => $q->where('invoice_id', $locked->id))->exists(), 422, 'A GCash checkout is already pending.');
                $payment = Payment::create(['landlord_id' => $locked->landlord_id, 'tenant_user_id' => $r->user()->id, 'method' => 'gcash', 'status' => 'pending', 'amount_centavos' => $locked->balance_centavos, 'currency' => 'PHP', 'provider_reference' => 'RS-PAY-' . Str::uuid()]);
                DB::table('payment_allocations')->insert(['payment_id' => $payment->id, 'invoice_id' => $locked->id, 'amount_centavos' => 0, 'created_at' => now(), 'updated_at' => now()]);
                return $payment;
            });
            $session = $paymongo->createCheckout($payment->provider_reference, $payment->amount_centavos, route('dashboard'), route('dashboard'));
            $payment->update(['checkout_session_id' => data_get($session, 'id')]);
            return redirect()->away(data_get($session, 'attributes.checkout_url'));
        } catch (Throwable $e) {
            if (isset($payment)) $payment->update(['status' => 'failed', 'failure_reason' => 'Checkout could not be started.']);
            report($e);
            return back()->withErrors(['payment' => 'Unable to start GCash checkout. Please try later.']);
        }
    }
}
