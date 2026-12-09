<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function tenant(Request $request, Receipt $receipt)
    {
        $receipt->load('payment.allocations.invoice.lease.unit.property');
        abort_unless($receipt->payment && $receipt->payment->tenant_user_id === $request->user()->id && $receipt->payment->status === 'paid', 404);
        return $this->download($receipt);
    }

    public function landlord(Request $request, Receipt $receipt)
    {
        $receipt->load('payment.allocations.invoice.lease.unit.property');
        $landlordId = $request->attributes->get('landlord_id');
        abort_unless($receipt->payment && $receipt->payment->landlord_id === $landlordId && $receipt->payment->status === 'paid', 404);
        return $this->download($receipt);
    }

    private function download(Receipt $receipt)
    {
        $payment = $receipt->payment;
        $allocation = $payment->allocations->first();
        $invoice = $allocation?->invoice;
        $lease = $invoice?->lease;
        $property = $lease?->unit?->property;
        $tenant = $lease?->tenant;

        $pdf = Pdf::loadView('receipts.pdf', [
            'receipt' => $receipt,
            'payment' => $payment,
            'invoice' => $invoice,
            'lease' => $lease,
            'property' => $property,
            'tenant' => $tenant,
        ]);
        return $pdf->download($receipt->receipt_number.'.pdf');
    }
}
