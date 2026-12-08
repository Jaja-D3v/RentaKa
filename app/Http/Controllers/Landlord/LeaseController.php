<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\ApartmentUnit;
use App\Models\Lease;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaseController extends Controller
{
    public function store(Request $r)
    {
        $landlord = $r->attributes->get('landlord_id');
        $d = $r->validate(['tenant_user_id' => 'required|integer', 'apartment_unit_id' => 'required|integer', 'start_date' => 'required|date', 'end_date' => 'required|date|after:start_date', 'due_day' => 'required|integer|min:1|max:28', 'monthly_rent' => 'required|numeric|min:1']);
        $unit = ApartmentUnit::where('landlord_id', $landlord)->findOrFail($d['apartment_unit_id']);
        abort_unless(User::where('id', $d['tenant_user_id'])->whereHas('memberships', fn($q) => $q->where('landlord_id', $landlord)->where('membership_role', 'TENANT'))->exists(), 404);
        DB::transaction(function () use ($unit, $d, $landlord) {
            abort_if(Lease::where('apartment_unit_id', $unit->id)->where('status', 'active')->lockForUpdate()->exists(), 422, 'Unit already has an active lease.');
            Lease::create(['landlord_id' => $landlord, 'tenant_user_id' => $d['tenant_user_id'], 'apartment_unit_id' => $unit->id, 'start_date' => $d['start_date'], 'end_date' => $d['end_date'], 'due_day' => $d['due_day'], 'monthly_rent_centavos' => (int)round($d['monthly_rent'] * 100), 'status' => 'active']);
            $unit->update(['availability_status' => 'occupied']);
        });
        return back()->with('status', 'Lease activated and unit marked occupied.');
    }
    public function terminate(Request $r, Lease $lease)
    {
        abort_unless($lease->landlord_id === $r->attributes->get('landlord_id'), 404);
        $d = $r->validate(['reason' => 'required|string|max:1000']);
        DB::transaction(function () use ($lease, $d) {
            $lease->update(['status' => 'terminated', 'terminated_at' => now(), 'termination_reason' => $d['reason']]);
            $lease->unit()->update(['availability_status' => 'available']);
        });
        return back()->with('status', 'Lease terminated. Historical lease information remains available.');
    }
}
