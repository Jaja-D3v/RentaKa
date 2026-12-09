<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\ApartmentListing;
use App\Models\ApartmentUnit;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $r)
    {
        $properties = Property::where('landlord_id', $r->attributes->get('landlord_id'))->withCount('units')->paginate(12);
        return view('landlord.properties', compact('properties'));
    }
    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|max:120',
            'address' => 'required|max:255',
            'city' => 'required|max:120',
            'description' => 'nullable|max:2000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);
        if (isset($d['latitude'], $d['longitude'])) $d['geocoded_at'] = now();
        $d['landlord_id'] = $r->attributes->get('landlord_id');
        Property::create($d);
        return back()->with('status', 'Property added.');
    }
    public function unit(Request $r, Property $property)
    {
        abort_unless($property->landlord_id === $r->attributes->get('landlord_id'), 404);
        $d = $r->validate(['unit_code' => 'required|max:30', 'monthly_rent' => 'required|numeric|min:1', 'bedrooms' => 'nullable|integer|min:0|max:20', 'description' => 'nullable|max:2000']);
        ApartmentUnit::create(['landlord_id' => $property->landlord_id, 'property_id' => $property->id, 'unit_code' => $d['unit_code'], 'monthly_rent_centavos' => (int)round($d['monthly_rent'] * 100), 'bedrooms' => $d['bedrooms'] ?? 0, 'description' => $d['description'] ?? null]);
        return back()->with('status', 'Apartment unit added.');
    }
    public function publish(Request $r, ApartmentUnit $unit)
    {
        abort_unless($unit->landlord_id === $r->attributes->get('landlord_id'), 404);
        $d = $r->validate(['title' => 'required|max:140', 'description' => 'nullable|max:2000']);
        ApartmentListing::updateOrCreate(['apartment_unit_id' => $unit->id], ['landlord_id' => $unit->landlord_id, 'title' => $d['title'], 'description' => $d['description'] ?? null, 'publication_status' => 'published', 'moderated' => false]);
        return back()->with('status', 'Listing submitted for moderation.');
    }
}
