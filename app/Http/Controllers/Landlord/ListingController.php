<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\ApartmentUnit;
use App\Models\Landlord;
use App\Services\ListingAllowanceService;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request, ListingAllowanceService $allowance)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $units = ApartmentUnit::where('landlord_id', $landlordId)->with(['property', 'listing', 'images'])
            ->when($request->filled('search'), fn($query) => $query->where(fn($units) => $units->where('unit_code', 'like', '%' . $request->string('search') . '%')->orWhereHas('property', fn($property) => $property->where('name', 'like', '%' . $request->string('search') . '%'))))
            ->when($request->filled('availability'), fn($query) => $query->where('availability_status', $request->string('availability')))
            ->latest()->paginate(15)->withQueryString();
        $landlord = Landlord::findOrFail($landlordId);
        $summary = $allowance->summary($landlord) + [
            'properties' => $landlord->properties()->count(),
            'rooms' => ApartmentUnit::where('landlord_id', $landlordId)->count(),
            'available' => ApartmentUnit::where('landlord_id', $landlordId)->where('availability_status', 'available')->count(),
            'occupied' => ApartmentUnit::where('landlord_id', $landlordId)->where('availability_status', 'occupied')->count(),
        ];
        return view('landlord.listings', compact('units', 'summary'));
    }
}
