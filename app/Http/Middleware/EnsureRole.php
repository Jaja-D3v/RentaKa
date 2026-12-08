<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless($request->user() && $request->user()->status === 'active' && in_array($request->user()->role, $roles, true), 403);
        if ($request->user()->role === 'SUPER_ADMIN' && empty($request->user()->mfa_secret)) abort(403, 'Super Admin MFA must be configured.');
        return $next($request);
    }
}
