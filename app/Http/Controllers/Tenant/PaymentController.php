<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function cash(Request $r, Invoice $invoice)
    {
        $tenant = $r->user();
        abort_unless($invoice->lease->tenant_user_id === $tenant->id && $invoice->balance_centavos > 0, 404);
        DB::transaction(function () use ($invoice, $tenant) {
            $invoice = Invoice::lockForUpdate()->findOrFail($invoice->id);
            abort_if(Payment::where('tenant_user_id', $tenant->id)
                ->where('status', 'pending')
                ->where('method', 'cash')
                ->whereHas('allocations', fn ($query) => $query->where('invoice_id', $invoice->id))
                ->exists(), 422, 'A cash payment request is already pending.');
            $payment = Payment::create(['landlord_id' => $invoice->landlord_id, 'tenant_user_id' => $tenant->id, 'method' => 'cash', 'status' => 'pending', 'amount_centavos' => $invoice->balance_centavos]);
            DB::table('payment_allocations')->insert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'amount_centavos' => 0, 'created_at' => now(), 'updated_at' => now()]);
            DB::table('cash_payment_requests')->insert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id, 'created_at' => now(), 'updated_at' => now()]);
        });
        return back()->with('status', 'Cash payment request sent to your landlord for confirmation.');
    }
}
