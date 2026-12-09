<?php

namespace App\Http\Controllers;

use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\Payment;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\Lease;
use App\Models\ApartmentListing;
use App\Models\Receipt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $r)
    {
        $u = $r->user();
        if ($u->role === 'SUPER_ADMIN') return view('super-admin.dashboard', ['stats' => ['landlords'=>Landlord::count(), 'activeLandlords'=>Landlord::where('status','active')->count(), 'pendingLandlords'=>Landlord::where('status','pending')->count(), 'suspendedLandlords'=>Landlord::where('status','suspended')->count(), 'tenants'=>User::where('role','TENANT')->count(), 'leases'=>Lease::where('status','active')->count(), 'properties'=>\App\Models\Property::count(), 'units'=>ApartmentUnit::count(), 'available'=>ApartmentUnit::where('availability_status','available')->count(), 'occupied'=>ApartmentUnit::where('availability_status','occupied')->count(), 'published'=>ApartmentListing::where('publication_status','published')->count(), 'collections'=>Payment::where('status','paid')->sum('amount_centavos'), 'gcash'=>Payment::where('status','paid')->where('method','gcash')->sum('amount_centavos'), 'cash'=>Payment::where('status','paid')->where('method','cash')->sum('amount_centavos'), 'pendingCash'=>Payment::where('status','pending')->where('method','cash')->count(), 'failed'=>Payment::where('status','failed')->count(), 'security'=>SecurityEvent::where('incident_status','open')->count()], 'events'=>SecurityEvent::latest()->limit(8)->get()]);
        $landlordId = $r->attributes->get('landlord_id');
        if ($u->role === 'ADMIN') return view('landlord.dashboard', ['units' => ApartmentUnit::where('landlord_id', $landlordId)->count(), 'available' => ApartmentUnit::where('landlord_id', $landlordId)->where('availability_status', 'available')->count(), 'outstanding' => Invoice::where('landlord_id', $landlordId)->sum('balance_centavos')]);
        $payments = Payment::where('tenant_user_id', $u->id)->where('status', 'paid')->latest('paid_at')->limit(20)->get();
        $receipts = Receipt::whereHas('payment', fn ($query) => $query->where('tenant_user_id', $u->id))->latest()->limit(20)->get();
        return view('tenant.dashboard', [
            'invoices' => Invoice::whereHas('lease', fn($q) => $q->where('tenant_user_id', $u->id))->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])->get(),
            'payments' => $payments,
            'receipts' => $receipts,
        ]);
    }
}
