<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantInvitationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255']);
        $token = Str::random(64);
        UserInvitation::where('landlord_id', $request->attributes->get('landlord_id'))->where('email', $data['email'])->whereNull('used_at')->delete();
        UserInvitation::create(['landlord_id' => $request->attributes->get('landlord_id'), 'email' => $data['email'], 'token_hash' => hash('sha256', $token), 'intended_role' => 'TENANT', 'expires_at' => now()->addDays(7), 'invited_by' => $request->user()->id]);
        return back()->with('status', 'Invitation created. Send this secure link once: ' . route('invitations.accept', ['token' => $token]));
    }
}
