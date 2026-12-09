<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaintenanceRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = MaintenanceRequest::where('tenant_user_id', $request->user()->id)->with('attachments')->latest()->paginate(15);
        return view('tenant.maintenance', compact('requests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'], 'description' => ['required', 'string', 'max:4000'],
            'category' => ['required', 'string', 'max:60'], 'priority' => ['required', 'in:low,normal,high,emergency'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ]);
        $lease = Lease::where('tenant_user_id', $request->user()->id)->where('status', 'active')->latest('start_date')->firstOrFail();
        $maintenance = DB::transaction(fn () => MaintenanceRequest::create([
            ...collect($data)->except('attachments')->all(), 'landlord_id' => $lease->landlord_id,
            'apartment_unit_id' => $lease->apartment_unit_id, 'tenant_user_id' => $request->user()->id,
        ]));
        foreach ($request->file('attachments', []) as $file) {
            $path = $file->storeAs('maintenance/'.$maintenance->id, Str::uuid().'.'.$file->extension(), 'local');
            $maintenance->attachments()->create(['path' => $path, 'mime_type' => $file->getMimeType(), 'size_bytes' => $file->getSize()]);
        }
        return back()->with('status', 'Maintenance request submitted.');
    }
}
