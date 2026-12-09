<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Illuminate\Support\Str; use Symfony\Component\HttpFoundation\Response;
class AssignCorrelationId { public function handle(Request $r, Closure $next): Response { $r->attributes->set('correlation_id',(string)Str::uuid()); $response=$next($r); $response->headers->set('X-Request-Id',$r->attributes->get('correlation_id')); return $response; } }
