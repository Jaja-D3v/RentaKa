<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Request;

class CashPaymentController extends Controller
{
    public function confirm(Request $r, Payment $payment, PaymentService $service)
    {
        $landlordId = $r->attributes->get('landlord_id');
        abort_unless($payment->landlord_id === $landlordId && $payment->method === 'cash', 404);
        $invoice = Invoice::where('landlord_id', $landlordId)->findOrFail($r->integer('invoice_id'));
        $d = $r->validate(['invoice_id' => 'required|integer', 'amount' => 'required|numeric|min:0.01']);
        $service->confirm($payment, $invoice, (int)round($d['amount'] * 100), $r->user()->id);
        return back()->with('status', 'Cash payment confirmed and receipt data recorded.');
    }
}
