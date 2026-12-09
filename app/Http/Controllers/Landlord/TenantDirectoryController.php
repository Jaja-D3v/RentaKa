<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\LandlordMembership;
use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class TenantDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $tenants = LandlordMembership::with('user')
            ->where('landlord_id', $landlordId)
            ->where('membership_role', 'TENANT')
            ->where('status', 'active')
            ->whereHas('user', function ($query) use ($request) {
                if ($request->filled('q')) {
                    $query->where(function ($sub) use ($request) {
                        $sub->where('name', 'like', '%'.$request->string('q').'%')
                            ->orWhere('email', 'like', '%'.$request->string('q').'%');
                    });
                }
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();
        return view('landlord.tenants', compact('tenants'));
    }

    public function show(Request $request, User $tenant)
    {
        $landlordId = $request->attributes->get('landlord_id');
        abort_unless($tenant->role === 'TENANT', 404);
        abort_unless(LandlordMembership::where('landlord_id', $landlordId)->where('user_id', $tenant->id)->where('membership_role', 'TENANT')->where('status', 'active')->exists(), 404);
        $leases = \App\Models\Lease::where('landlord_id', $landlordId)->where('tenant_user_id', $tenant->id)->with('unit.property', 'invoices')->latest()->get();
        $invoices = \App\Models\Invoice::where('landlord_id', $landlordId)->whereHas('lease', fn ($query) => $query->where('tenant_user_id', $tenant->id))->latest('issue_date')->limit(20)->get();
        $payments = \App\Models\Payment::where('landlord_id', $landlordId)->where('tenant_user_id', $tenant->id)->latest()->limit(20)->get();
        $maintenance = MaintenanceRequest::where('landlord_id', $landlordId)->where('tenant_user_id', $tenant->id)->latest()->limit(20)->get();
        return view('landlord.tenant-detail', compact('tenant', 'leases', 'invoices', 'payments', 'maintenance'));
    }
}
