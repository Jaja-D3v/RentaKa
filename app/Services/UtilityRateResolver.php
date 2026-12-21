<?php

namespace App\Services;

use App\Models\UtilityMeter;
use App\Models\UtilityRate;
use Illuminate\Support\Carbon;

class UtilityRateResolver
{
    public function forMeter(UtilityMeter $meter, ?Carbon $on = null): ?UtilityRate
    {
        $date = ($on ?: now())->toDateString();
        $scopeKeys = ['unit:'.$meter->apartment_unit_id, 'property:'.$meter->property_id, 'default'];

        foreach ($scopeKeys as $scopeKey) {
            $rate = UtilityRate::where('landlord_id', $meter->landlord_id)
                ->where('meter_type', $meter->meter_type)
                ->where('scope_key', $scopeKey)
                ->whereDate('effective_from', '<=', $date)
                ->where(fn ($query) => $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $date))
                ->latest('effective_from')
                ->first();
            if ($rate) return $rate;
        }

        return null;
    }
}
