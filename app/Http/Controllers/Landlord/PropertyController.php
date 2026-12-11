<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\ApartmentListing;
use App\Models\ApartmentImage;
use App\Models\ApartmentUnit;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Landlord;
use App\Services\ListingAllowanceService;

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
            'address' => 'nullable|max:255',
            'city' => 'nullable|max:120',
            'description' => 'nullable|max:2000',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'location_confirmed' => 'accepted',
        ]);
        $d['address'] = $d['address'] ?: 'Map-selected location '.$d['latitude'].', '.$d['longitude'];
        $d['city'] = $d['city'] ?: 'Location pending address verification';
        $d['geocoded_at'] = now(); unset($d['location_confirmed']);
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
    public function publish(Request $r, ApartmentUnit $unit, ListingAllowanceService $allowance)
    {
        abort_unless($unit->landlord_id === $r->attributes->get('landlord_id'), 404);
        $d = $r->validate(['title' => 'required|max:140', 'description' => 'nullable|max:2000']);
        DB::transaction(function () use ($unit, $d, $allowance) {
            $unit = ApartmentUnit::lockForUpdate()->findOrFail($unit->id);
            $existing = ApartmentListing::where('apartment_unit_id', $unit->id)->lockForUpdate()->first();
            $landlord = Landlord::lockForUpdate()->findOrFail($unit->landlord_id);
            if (! $existing || ! in_array($existing->publication_status, ['pending', 'published'], true)) $allowance->assertCanReserve($landlord, $existing?->id);
            ApartmentListing::updateOrCreate(['apartment_unit_id' => $unit->id], ['landlord_id' => $unit->landlord_id, 'title' => $d['title'], 'description' => $d['description'] ?? null, 'publication_status' => 'pending', 'moderated' => false]);
        });
        return back()->with('status', 'Listing submitted for moderation and a posting slot has been reserved.');
    }
    public function unpublish(Request $request, ApartmentUnit $unit)
    {
        abort_unless($unit->landlord_id === $request->attributes->get('landlord_id'), 404);
        ApartmentListing::where('apartment_unit_id', $unit->id)->update(['publication_status' => 'unpublished', 'moderated' => false]);
        return back()->with('status', 'Listing unpublished and its posting slot released.');
    }

    public function uploadImage(Request $request, ApartmentUnit $unit)
    {
        abort_unless($unit->landlord_id === $request->attributes->get('landlord_id'), 404);
        if ($request->hasFile('image')) $request->files->set('images', [$request->file('image')]);
        $data = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['file', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:15360', 'dimensions:min_width=320,min_height=240,max_width=6000,max_height=6000'],
            'alt_text' => ['nullable', 'string', 'max:180'],
        ]);
        $existing = $unit->images()->count(); abort_if($existing + count($data['images']) > 10, 422, 'A listing can have no more than ten images.');
        $paths = [];
        try {
            DB::transaction(function () use ($unit, $data, &$paths, $existing) {
                foreach ($data['images'] as $offset => $file) {
                    $path = 'apartments/'.$unit->id.'/'.Str::uuid().'.'.$file->extension();
                    $storedPath = Storage::disk('public')->putFileAs(dirname($path), $file, basename($path));

                    if ($storedPath !== $path || ! Storage::disk('public')->exists($path)) {
                        throw new \RuntimeException('The image could not be stored. Please try again.');
                    }

                    $paths[] = $path;
                    $unit->images()->create([
                        'path' => $path,
                        'alt_text' => $data['alt_text'] ?? null,
                        'is_primary' => $existing === 0 && $offset === 0,
                        'sort_order' => $existing + $offset + 1,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($paths);

            return back()->withInput()->withErrors(['image' => 'Upload failed. No photos were added. Please try again.']);
        }
        return back()->with('status', count($paths).' apartment image(s) uploaded.');
    }

    public function primaryImage(Request $request, ApartmentUnit $unit, ApartmentImage $image)
    {
        abort_unless($unit->landlord_id === $request->attributes->get('landlord_id') && $image->apartment_unit_id === $unit->id, 404);
        DB::transaction(function () use ($unit, $image) {
            $unit->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });
        return back()->with('status', 'Cover image updated.');
    }

    public function deleteImage(Request $request, ApartmentUnit $unit, ApartmentImage $image)
    {
        abort_unless($unit->landlord_id === $request->attributes->get('landlord_id') && $image->apartment_unit_id === $unit->id, 404);
        $path = $image->path;
        DB::transaction(function () use ($unit, $image) {
            $wasPrimary = $image->is_primary;
            $image->delete();
            if ($wasPrimary && ($replacement = $unit->images()->orderBy('sort_order')->first())) $replacement->update(['is_primary' => true]);
        });
        Storage::disk('public')->delete($path);
        return back()->with('status', 'Apartment image deleted.');
    }
}
