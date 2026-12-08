<?php

namespace App\Http\Middleware;

use App\Models\LandlordMembership;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkspace
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->role !== 'SUPER_ADMIN') {
            $membership = LandlordMembership::where('user_id', $user->id)->where('status', 'active')->first();
            abort_unless($membership, 403, 'An active workspace membership is required.');
            $request->attributes->set('landlord_id', $membership->landlord_id);
        }
        return $next($request);
    }
}
