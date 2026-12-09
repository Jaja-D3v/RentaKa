<?php

namespace App\Services;

use App\Models\ApartmentUnit;
use App\Models\Lease;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RentalLifecycleService
{
    /** Synchronizes time-based lease states and unit occupancy; safe to run repeatedly. */
    public function reconcile(?Carbon $date = null): int
    {
        $today = ($date ?: now('Asia/Manila'))->copy()->timezone('Asia/Manila')->startOfDay();
        $changed = 0;
        DB::transaction(function () use ($today, &$changed) {
            Lease::where('status', 'pending')->whereDate('start_date', '<=', $today->toDateString())->orderBy('id')->each(function (Lease $lease) use ($today, &$changed) {
                if (Carbon::parse($lease->end_date, 'Asia/Manila')->lt($today)) {
                    $lease->update(['status' => 'expired']);
                    $changed++;
                    return;
                }
                $lease->update(['status' => 'active']);
                $changed++;
            });
            Lease::where('status', 'active')->whereDate('end_date', '<', $today->toDateString())->orderBy('id')->each(function (Lease $lease) use (&$changed) {
                $lease->update(['status' => 'expired']);
                $changed++;
            });
            ApartmentUnit::orderBy('id')->each(function (ApartmentUnit $unit) use ($today, &$changed) {
                $occupied = Lease::where('apartment_unit_id', $unit->id)->where('status', 'active')->whereDate('start_date', '<=', $today->toDateString())->whereDate('end_date', '>=', $today->toDateString())->exists();
                $status = $occupied ? 'occupied' : 'available';
                if ($unit->availability_status !== $status) {
                    $unit->update(['availability_status' => $status]);
                    $changed++;
                }
            });
        });
        return $changed;
    }
}
