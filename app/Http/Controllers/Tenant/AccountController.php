<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function leases(Request $request)
    {
        $leases = Lease::where('tenant_user_id', $request->user()->id)->with('unit.property')->latest()->paginate(20);
        return view('tenant.leases', compact('leases'));
    }

    public function lease(Request $request, Lease $lease)
    {
        abort_unless($lease->tenant_user_id === $request->user()->id, 404);
        $lease->load('unit.property', 'invoices');
        return view('tenant.lease-detail', compact('lease'));
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->lease && $invoice->lease->tenant_user_id === $request->user()->id, 404);
        $invoice->load('lease.unit.property');
        $payments = \App\Models\Payment::where('tenant_user_id', $request->user()->id)
            ->whereHas('allocations', fn ($query) => $query->where('invoice_id', $invoice->id))
            ->latest()
            ->get();
        return view('tenant.invoice-detail', compact('invoice', 'payments'));
    }
}
