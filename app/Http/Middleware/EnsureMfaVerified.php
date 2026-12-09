<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
class EnsureMfaVerified { public function handle(Request $request, Closure $next): Response { $user=$request->user(); if (!$user) return redirect()->route('login'); if (!$user->mfa_confirmed_at) { if ($user->isSuperAdmin()) return redirect()->route('mfa.enroll'); return $next($request); } if ((int)$request->session()->get('mfa_verified_user_id') !== $user->id) return redirect()->route('mfa.challenge'); return $next($request); } }
