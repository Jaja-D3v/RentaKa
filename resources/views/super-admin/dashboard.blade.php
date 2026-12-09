@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Super Admin" title="Platform overview" description="Monitor workspace health, accounts, portfolio activity, and security.">
    <x-slot:actions>
        <a href="{{ route('admin.landlords') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-rentspace-line bg-white px-4 py-2 text-sm font-semibold transition hover:bg-rentspace-paper"><i data-lucide="building-2" aria-hidden="true"></i>Landlords</a>
        <a href="{{ route('admin.security') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-rentspace-green px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#124936]"><i data-lucide="shield-check" aria-hidden="true"></i>Security Center</a>
    </x-slot:actions>
</x-page-header>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Platform statistics">
    <x-stat-card label="Landlord workspaces" value="{{ $stats['landlords'] }}" icon="building-2" detail="{{ $stats['activeLandlords'] }} active" />
    <x-stat-card label="Registered tenants" value="{{ $stats['tenants'] }}" icon="users" detail="Tenant accounts" />
    <x-stat-card label="Active leases" value="{{ $stats['leases'] }}" icon="file-text" detail="{{ $stats['units'] }} total units" />
    <x-stat-card label="Open incidents" value="{{ $stats['security'] }}" icon="shield-alert" detail="Awaiting investigation" />
    <x-stat-card label="Available units" value="{{ $stats['available'] }}" icon="door-open" detail="{{ $stats['occupied'] }} occupied" />
    <x-stat-card label="Published listings" value="{{ $stats['published'] }}" icon="home" detail="Public apartment listings" />
    <x-stat-card label="Recorded volume" value="₱{{ number_format($stats['collections']/100,2) }}" icon="circle-dollar-sign" detail="Transaction volume, not revenue" />
    <x-stat-card label="Pending cash" value="{{ $stats['pendingCash'] }}" icon="clock-3" detail="{{ $stats['failed'] }} failed payments" />
</section>

<section class="mt-6">
    <x-card class="overflow-hidden rentspace-enter">
        <div class="flex items-center justify-between border-b border-rentspace-line px-5 py-4"><div><h2 class="font-semibold">Recent security events</h2><p class="mt-1 text-sm text-rentspace-muted">Sanitized platform activity</p></div><a href="{{ route('admin.security') }}" class="text-sm font-semibold text-rentspace-green">Open center</a></div>
        <x-table>
            <thead><tr class="border-b border-rentspace-line bg-rentspace-paper/60"><th class="px-5 py-3 font-semibold text-rentspace-muted">Time</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Event</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Severity</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Status</th></tr></thead>
            <tbody>
            @forelse($events as $event)
                @php $tone = in_array($event->severity,['high','critical']) ? 'danger' : ($event->severity === 'medium' ? 'warning' : 'neutral'); @endphp
                <tr class="border-b border-rentspace-line last:border-0"><td class="whitespace-nowrap px-5 py-4 text-rentspace-muted">{{ $event->created_at->format('M j, H:i') }}</td><td class="px-5 py-4 font-medium">{{ $event->event_type }}</td><td class="px-5 py-4"><x-status-badge :tone="$tone">{{ ucfirst($event->severity) }}</x-status-badge></td><td class="px-5 py-4"><x-status-badge>{{ ucfirst(str_replace('_',' ', $event->incident_status)) }}</x-status-badge></td></tr>
            @empty
                <tr><td colspan="4"><x-empty-state title="No security events" description="Recorded events will appear here." /></td></tr>
            @endforelse
            </tbody>
        </x-table>
    </x-card>
</section>
@endsection
