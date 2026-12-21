<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\ApartmentUnit;
use App\Models\Property;
use App\Models\UtilityMeter;
use App\Models\UtilityMeterReading;
use App\Models\UtilityMeterReplacement;
use App\Models\UtilityRate;
use App\Services\UtilityRateResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class UtilityMeterController extends Controller
{
    public function index(Request $request, UtilityRateResolver $rates)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $filters = $request->validate(['property_id' => 'nullable|integer', 'apartment_unit_id' => 'nullable|integer']);
        $properties = Property::where('landlord_id', $landlordId)->with('units:id,property_id,unit_code')->orderBy('name')->get();
        $units = ApartmentUnit::where('landlord_id', $landlordId)->when($filters['property_id'] ?? null, fn ($query, $id) => $query->where('property_id', $id))->orderBy('unit_code')->get(['id', 'property_id', 'unit_code']);
        if (!empty($filters['property_id'])) abort_unless($properties->contains('id', (int) $filters['property_id']), 404);
        if (!empty($filters['apartment_unit_id'])) abort_unless($units->contains('id', (int) $filters['apartment_unit_id']), 404);

        $meters = UtilityMeter::where('landlord_id', $landlordId)
            ->with('property:id,name', 'unit:id,unit_code')
            ->when($filters['property_id'] ?? null, fn ($query, $id) => $query->where('property_id', $id))
            ->when($filters['apartment_unit_id'] ?? null, fn ($query, $id) => $query->where('apartment_unit_id', $id))
            ->latest()->paginate(20)->withQueryString();
        $meters->getCollection()->each(fn (UtilityMeter $meter) => $meter->setAttribute('resolvedRate', $rates->forMeter($meter)));
        $configuredRates = UtilityRate::where('landlord_id', $landlordId)->whereNull('effective_to')->latest('effective_from')->get();

        return view('landlord.utilities.index', compact('properties', 'units', 'meters', 'configuredRates', 'filters'));
    }

    public function store(Request $request)
    {
        $data = $this->meterData($request);
        $landlordId = $request->attributes->get('landlord_id');
        $this->assertUnitBelongsToProperty($landlordId, $data['property_id'], $data['apartment_unit_id']);

        DB::transaction(function () use ($data, $landlordId, $request) {
            $this->assertNoActiveDuplicate($landlordId, $data['apartment_unit_id'], $data['meter_type']);
            $meter = UtilityMeter::create($data + ['landlord_id' => $landlordId, 'measurement_unit' => $data['meter_type'] === 'water' ? 'm3' : 'kwh', 'status' => 'active', 'active_key' => 'active']);
            UtilityMeterReading::create(['utility_meter_id' => $meter->id, 'landlord_id' => $landlordId, 'reading' => $data['initial_reading'], 'reading_date' => $data['initial_reading_date'], 'reading_type' => 'initial', 'recorded_by' => $request->user()->id]);
        });

        return back()->with('status', 'Utility meter and its initial reading were saved.');
    }

    public function update(Request $request, UtilityMeter $meter)
    {
        $this->assertOwner($request, $meter);
        $data = $request->validate(['serial_number' => 'nullable|string|max:120', 'installation_date' => 'nullable|date', 'status' => ['required', Rule::in(['active', 'inactive'])]]);
        DB::transaction(function () use ($meter, $data, $request) {
            $meter = UtilityMeter::lockForUpdate()->findOrFail($meter->id);
            if ($data['status'] === 'active') $this->assertNoActiveDuplicate($meter->landlord_id, $meter->apartment_unit_id, $meter->meter_type, $meter->id);
            $meter->update($data + ['active_key' => $data['status'] === 'active' ? 'active' : null]);
        });
        return back()->with('status', 'Meter information updated.');
    }

    public function replace(Request $request, UtilityMeter $meter)
    {
        $this->assertOwner($request, $meter);
        $data = $request->validate(['meter_identifier' => 'required|string|max:80', 'serial_number' => 'nullable|string|max:120', 'initial_reading' => 'required|decimal:0,3|min:0|max:99999999999.999', 'initial_reading_date' => 'required|date', 'installation_date' => 'nullable|date', 'replaced_on' => 'required|date', 'reason' => 'nullable|string|max:500']);
        DB::transaction(function () use ($meter, $data, $request) {
            $previous = UtilityMeter::lockForUpdate()->findOrFail($meter->id);
            abort_unless($previous->status === 'active', 422, 'Only an active meter can be replaced.');
            $previous->update(['status' => 'replaced', 'active_key' => null]);
            $replacement = UtilityMeter::create(['landlord_id' => $previous->landlord_id, 'property_id' => $previous->property_id, 'apartment_unit_id' => $previous->apartment_unit_id, 'meter_type' => $previous->meter_type, 'measurement_unit' => $previous->measurement_unit, 'meter_identifier' => $data['meter_identifier'], 'serial_number' => $data['serial_number'] ?? null, 'initial_reading' => $data['initial_reading'], 'initial_reading_date' => $data['initial_reading_date'], 'installation_date' => $data['installation_date'] ?? null, 'status' => 'active', 'active_key' => 'active']);
            UtilityMeterReading::create(['utility_meter_id' => $replacement->id, 'landlord_id' => $previous->landlord_id, 'reading' => $data['initial_reading'], 'reading_date' => $data['initial_reading_date'], 'reading_type' => 'initial', 'recorded_by' => $request->user()->id]);
            UtilityMeterReplacement::create(['landlord_id' => $previous->landlord_id, 'previous_meter_id' => $previous->id, 'replacement_meter_id' => $replacement->id, 'replaced_on' => $data['replaced_on'], 'reason' => $data['reason'] ?? null, 'recorded_by' => $request->user()->id]);
        });
        return back()->with('status', 'Meter replaced; the previous meter and its reading history were preserved.');
    }

    public function storeRate(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $data = $request->validate(['meter_type' => ['required', Rule::in(['water', 'electricity'])], 'rate_per_unit' => 'required|decimal:0,4|gt:0|max:9999999.9999', 'scope' => ['required', Rule::in(['default', 'property', 'unit'])], 'property_id' => 'nullable|integer', 'apartment_unit_id' => 'nullable|integer', 'effective_from' => 'required|date']);
        [$propertyId, $unitId, $scopeKey] = $this->rateScope($landlordId, $data);
        DB::transaction(function () use ($data, $landlordId, $propertyId, $unitId, $scopeKey, $request) {
            $existing = UtilityRate::where(['landlord_id' => $landlordId, 'meter_type' => $data['meter_type'], 'scope_key' => $scopeKey])->whereDate('effective_from', $data['effective_from'])->lockForUpdate()->first();
            if ($existing) { $existing->update(['rate_per_unit' => $data['rate_per_unit'], 'created_by' => $request->user()->id]); return; }
            UtilityRate::where(['landlord_id' => $landlordId, 'meter_type' => $data['meter_type'], 'scope_key' => $scopeKey])->whereNull('effective_to')->update(['effective_to' => Carbon::parse($data['effective_from'])->subDay()->toDateString()]);
            UtilityRate::create(['landlord_id' => $landlordId, 'property_id' => $propertyId, 'apartment_unit_id' => $unitId, 'meter_type' => $data['meter_type'], 'scope_key' => $scopeKey, 'rate_per_unit' => $data['rate_per_unit'], 'effective_from' => $data['effective_from'], 'created_by' => $request->user()->id]);
        });
        return back()->with('status', 'Utility rate saved. Unit rates override property rates, which override default rates.');
    }

    private function meterData(Request $request): array { return $request->validate(['property_id' => 'required|integer', 'apartment_unit_id' => 'required|integer', 'meter_type' => ['required', Rule::in(['water', 'electricity'])], 'meter_identifier' => 'required|string|max:80', 'serial_number' => 'nullable|string|max:120', 'initial_reading' => 'required|decimal:0,3|min:0|max:99999999999.999', 'initial_reading_date' => 'required|date', 'installation_date' => 'nullable|date']); }
    private function assertOwner(Request $request, UtilityMeter $meter): void { abort_unless($meter->landlord_id === $request->attributes->get('landlord_id'), 404); }
    private function assertUnitBelongsToProperty(int $landlordId, int $propertyId, int $unitId): void { abort_unless(Property::where('landlord_id', $landlordId)->whereKey($propertyId)->exists() && ApartmentUnit::where('landlord_id', $landlordId)->where('property_id', $propertyId)->whereKey($unitId)->exists(), 422, 'The selected unit does not belong to this property.'); }
    private function assertNoActiveDuplicate(int $landlordId, int $unitId, string $type, ?int $except = null): void { abort_if(UtilityMeter::where('landlord_id', $landlordId)->where('apartment_unit_id', $unitId)->where('meter_type', $type)->where('status', 'active')->when($except, fn ($query) => $query->whereKeyNot($except))->lockForUpdate()->exists(), 422, 'This unit already has an active meter for that utility type.'); }
    private function rateScope(int $landlordId, array $data): array { if ($data['scope'] === 'default') return [null, null, 'default']; if ($data['scope'] === 'property') { abort_unless(!empty($data['property_id']) && Property::where('landlord_id', $landlordId)->whereKey($data['property_id'])->exists(), 422, 'Select a property in this workspace.'); return [(int) $data['property_id'], null, 'property:'.$data['property_id']]; } abort_unless(!empty($data['apartment_unit_id']) && ($unit = ApartmentUnit::where('landlord_id', $landlordId)->find($data['apartment_unit_id'])), 422, 'Select a unit in this workspace.'); return [$unit->property_id, $unit->id, 'unit:'.$unit->id]; }
}
