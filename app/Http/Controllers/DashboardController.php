<?php

namespace App\Http\Controllers;

use App\Models\ApartmentUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $r)
    {
        $u = $r->user();
        if ($u->role === 'SUPER_ADMIN') return view('super-admin.dashboard', ['landlords' => Landlord::count(), 'units' => ApartmentUnit::count(), 'collections' => Payment::where('status', 'paid')->sum('amount_centavos')]);
        $landlordId = $r->attributes->get('landlord_id');
        if ($u->role === 'ADMIN') return view('landlord.dashboard', ['units' => ApartmentUnit::where('landlord_id', $landlordId)->count(), 'available' => ApartmentUnit::where('landlord_id', $landlordId)->where('availability_status', 'available')->count(), 'outstanding' => Invoice::where('landlord_id', $landlordId)->sum('balance_centavos')]);
        return view('tenant.dashboard', ['invoices' => Invoice::whereHas('lease', fn($q) => $q->where('tenant_user_id', $u->id))->whereIn('status', ['unpaid', 'partially_paid'])->get()]);
    }
}
