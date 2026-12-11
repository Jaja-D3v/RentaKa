<?php

namespace App\Http\Controllers;

use App\Models\ApartmentListing;
use Illuminate\Http\Request;
use App\Services\RoutingService;

class PublicListingController extends Controller
{
    public function index(Request $r)
    {
        $listings = ApartmentListing::with(['unit.property', 'unit.images'])->where('publication_status', 'published')->where('moderated', true)->whereHas('unit', fn($q) => $q->where('availability_status', 'available'))->whereHas('unit.property.landlord', fn($q) => $q->where('status', 'active'))->when($r->city, fn($q, $city) => $q->whereHas('unit.property', fn($p) => $p->where('city', 'like', "%$city%")))->paginate(9)->withQueryString();
        return view('public.home', compact('listings'));
    }
    public function show(ApartmentListing $listing)
    {
        abort_unless($this->isPublic($listing), 404);
        $listing->load('unit.property.landlord', 'unit.images');
        return view('public.show', compact('listing'));
    }
    public function route(Request $request, ApartmentListing $listing, RoutingService $routing)
    {
        abort_unless($this->isPublic($listing), 404);
        $property=$listing->unit->property; abort_unless($property && $property->latitude !== null && $property->longitude !== null, 404);
        $data=$request->validate(['latitude'=>'required|numeric|between:-90,90','longitude'=>'required|numeric|between:-180,180']);
        try { return response()->json(['route'=>$routing->driving((float)$data['latitude'],(float)$data['longitude'],(float)$property->latitude,(float)$property->longitude)]); }
        catch (\Throwable $e) { report($e); return response()->json(['message'=>'Directions are currently unavailable. You can still open Google Maps.'],503); }
    }
    private function isPublic(ApartmentListing $listing): bool
    {
        return $listing->publication_status === 'published' && $listing->moderated && $listing->unit->availability_status === 'available' && $listing->unit->property->landlord->status === 'active';
    }
}
