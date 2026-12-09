<?php

namespace App\Http\Controllers;

use App\Models\ApartmentImage;
use App\Models\MaintenanceAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function apartment(Request $request, ApartmentImage $image)
    {
        $image->loadMissing('unit.listing', 'unit.property.landlord');
        $listing = $image->unit?->listing;
        $isPublic = $listing && $listing->publication_status === 'published' && $listing->moderated && $image->unit->availability_status === 'available' && $image->unit->property->landlord->status === 'active';
        $isOwner = $request->user() && $request->user()->role === 'ADMIN' && $request->user()->landlordMembership?->landlord_id === $image->unit->landlord_id;
        abort_unless($isPublic || $isOwner, 404);
        abort_unless(Storage::disk('public')->exists($image->path), 404);

        return Storage::disk('public')->response($image->path, null, ['Cache-Control' => 'public, max-age=86400']);
    }

    public function maintenance(Request $request, MaintenanceAttachment $attachment)
    {
        $attachment->loadMissing('maintenanceRequest');
        $maintenance = $attachment->maintenanceRequest;
        $landlordId = $request->attributes->get('landlord_id');
        abort_unless($maintenance && ($maintenance->tenant_user_id === $request->user()->id || ($landlordId && $maintenance->landlord_id === $landlordId)), 404);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->response($attachment->path, null, ['Cache-Control' => 'private, no-store']);
    }
}
