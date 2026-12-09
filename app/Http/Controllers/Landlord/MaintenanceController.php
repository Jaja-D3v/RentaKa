<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $requests = MaintenanceRequest::where('landlord_id', $landlordId)->with(['attachments', 'unit.property'])
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('priority'), fn($query) => $query->where('priority', $request->string('priority')))
            ->when($request->filled('property'), fn($query) => $query->whereHas('unit', fn($unit) => $unit->where('property_id', $request->integer('property'))))
            ->when($request->filled('unit'), fn($query) => $query->where('apartment_unit_id', $request->integer('unit')))
            ->latest()->paginate(20)->withQueryString();
        $properties = Property::where('landlord_id', $landlordId)->with('units:id,property_id,unit_code')->orderBy('name')->get();
        return view('landlord.maintenance', compact('requests', 'properties'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance)
    {
        abort_unless($maintenance->landlord_id === $request->attributes->get('landlord_id'), 404);
        $data = $request->validate([
            'status' => ['required', 'in:submitted,acknowledged,in_progress,resolved,closed,rejected'],
            'priority' => ['nullable', 'in:low,normal,high,emergency'],
            'landlord_response' => ['nullable', 'string', 'max:4000'],
            'resolution_notes' => ['nullable', 'string', 'max:4000'],
        ]);
        $transitions = ['submitted' => ['submitted', 'acknowledged', 'in_progress', 'resolved', 'closed', 'rejected'], 'acknowledged' => ['acknowledged', 'in_progress', 'resolved', 'closed', 'rejected'], 'in_progress' => ['in_progress', 'resolved', 'closed', 'rejected'], 'resolved' => ['resolved', 'closed'], 'closed' => ['closed'], 'rejected' => ['rejected']];
        abort_unless(in_array($data['status'], $transitions[$maintenance->status] ?? [], true), 422, 'Invalid maintenance status transition.');
        $maintenance->update($data + ['priority' => $maintenance->priority, 'completed_at' => in_array($data['status'], ['resolved', 'closed'], true) ? ($maintenance->completed_at ?: now()) : null]);
        return back()->with('status', 'Maintenance request updated.');
    }
}
