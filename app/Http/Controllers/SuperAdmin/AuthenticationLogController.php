<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthenticationLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = DB::table('authentication_logs')
            ->leftJoin('users', 'users.id', '=', 'authentication_logs.user_id')
            ->select([
                'authentication_logs.id',
                'authentication_logs.event',
                'authentication_logs.ip_address',
                'authentication_logs.user_agent',
                'authentication_logs.correlation_id',
                'authentication_logs.created_at',
                'users.email',
            ])
            ->when($request->filled('event'), fn ($query) => $query->where('authentication_logs.event', $request->string('event')))
            ->when($request->filled('q'), fn ($query) => $query->where('users.email', 'like', '%'.$request->string('q').'%'))
            ->latest('authentication_logs.created_at')
            ->paginate(25)
            ->withQueryString();
        $logs->getCollection()->transform(function ($log) {
            if (is_string($log->ip_address) && str_contains($log->ip_address, '.')) {
                $log->ip_address = preg_replace('/\.\d+$/', '.0', $log->ip_address);
            } elseif (is_string($log->ip_address) && str_contains($log->ip_address, ':')) {
                $log->ip_address = substr($log->ip_address, 0, strrpos($log->ip_address, ':')).':0';
            }
            return $log;
        });
        $events = DB::table('authentication_logs')->distinct()->orderBy('event')->pluck('event');
        return view('super-admin.authentication-logs', compact('logs', 'events'));
    }
}
