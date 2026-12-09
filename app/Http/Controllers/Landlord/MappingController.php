<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\MappingService;
use Illuminate\Http\Request;

class MappingController extends Controller
{
    public function geocode(Request $request, MappingService $mapping)
    {
        $data = $request->validate(['query' => 'required|string|min:5|max:255']);
        try {
            return response()->json(['results' => $mapping->geocode($data['query'])]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Address geocoding is unavailable.'], 503);
        }
    }

    public function location(Request $request, Property $property)
    {
        abort_unless($property->landlord_id === $request->attributes->get('landlord_id'), 404);
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);
        $property->update([
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'geocoded_at' => now(),
        ]);
        return back()->with('status', 'Property location updated.');
    }

    public function reverse(Request $request, MappingService $mapping)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);
        try {
            return response()->json(['result' => $mapping->reverse((float) $data['latitude'], (float) $data['longitude'])]);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message' => 'Reverse geocoding is unavailable.'], 503);
        }
    }
}
