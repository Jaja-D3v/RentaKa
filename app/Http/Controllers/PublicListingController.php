<?php

namespace App\Http\Controllers;

use App\Models\ApartmentListing;
use Illuminate\Http\Request;

class PublicListingController extends Controller
{
    public function index(Request $r)
    {
        $listings = ApartmentListing::with('unit.property')->where('publication_status', 'published')->where('moderated', true)->whereHas('unit', fn($q) => $q->where('availability_status', 'available'))->when($r->city, fn($q, $city) => $q->whereHas('unit.property', fn($p) => $p->where('city', 'like', "%$city%")))->paginate(9)->withQueryString();
        return view('public.home', compact('listings'));
    }
    public function show(ApartmentListing $listing)
    {
        abort_unless($listing->publication_status === 'published' && $listing->moderated && $listing->unit->availability_status === 'available', 404);
        return view('public.show', compact('listing'));
    }
}
