@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Security" title="Authentication logs" description="Review sanitized sign-in and account-security events. Passwords and MFA factors are never included." />
<x-card class="mb-5 p-4">
    <form method="get" action="{{ route('admin.authentication-logs') }}" class="grid gap-3 sm:grid-cols-[minmax(180px,1fr)_220px_auto] sm:items-end"><x-input label="Account email" name="q" value="{{ request('q') }}" /><x-select label="Event" name="event">
            <option value="">All events</option>@foreach($events as $event)<option value="{{ $event }}" @selected(request('event')===$event)>{{ $event }}</option>@endforeach
        </x-select><x-button type="submit" variant="secondary"><i data-lucide="filter" aria-hidden="true"></i>Filter</x-button></form>
</x-card>
<x-card class="overflow-hidden"><x-table>
        <thead>
            <tr class="border-b border-rentspace-line bg-rentspace-paper/60">
                <th class="px-5 py-3 font-semibold text-rentspace-muted">Time</th>
                <th class="px-5 py-3 font-semibold text-rentspace-muted">Account</th>
                <th class="px-5 py-3 font-semibold text-rentspace-muted">Event</th>
                <th class="px-5 py-3 font-semibold text-rentspace-muted">IP address</th>
                <th class="px-5 py-3 font-semibold text-rentspace-muted">Correlation ID</th>
            </tr>
        </thead>
        <tbody>@forelse($logs as $log)<tr class="border-b border-rentspace-line last:border-0">
                <td class="whitespace-nowrap px-5 py-4 text-sm text-rentspace-muted">{{ $log->created_at }}</td>
                <td class="px-5 py-4 text-sm">{{ $log->email ?: 'Guest' }}</td>
                <td class="px-5 py-4"><x-status-badge>{{ str_replace('_',' ', $log->event) }}</x-status-badge></td>
                <td class="px-5 py-4 text-sm">{{ $log->ip_address ?: '—' }}</td>
                <td class="max-w-44 truncate px-5 py-4 font-mono text-xs text-rentspace-muted">{{ $log->correlation_id ?: '—' }}</td>
            </tr>@empty<tr>
                <td colspan="5"><x-empty-state title="No authentication logs" description="Matching sign-in or account-security events will appear here." /></td>
            </tr>@endforelse</tbody>
    </x-table></x-card>
@if($logs->hasPages())<div class="mt-6">{{ $logs->onEachSide(1)->links() }}</div>@endif
@endsection