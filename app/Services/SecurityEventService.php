<?php

namespace App\Services;

use App\Models\SecurityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SecurityEventService
{
    public function record(Request $r, string $type, string $severity, string $reason, ?string $action = null): SecurityEvent
    {
        return SecurityEvent::create(['user_id' => optional($r->user())->id, 'landlord_id' => $r->attributes->get('landlord_id'), 'event_type' => $type, 'category' => 'security', 'severity' => $severity, 'correlation_id' => $r->attributes->get('correlation_id'), 'ip_address' => $this->maskedIp((string)$r->ip()), 'user_agent' => Str::limit((string)$r->userAgent(), 255), 'http_method' => $r->method(), 'route' => optional($r->route())->uri(), 'reason' => Str::limit(strip_tags($reason), 1000), 'action_taken' => $action]);
    }
    private function maskedIp(string $ip): string
    {
        return str_contains($ip, ':') ? Str::beforeLast($ip, ':') . ':0' : preg_replace('/\.\d+$/', '.0', $ip);
    }
}
