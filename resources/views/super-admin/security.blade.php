@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Security" title="Security Center" description="Review sanitized security events and document investigation decisions." />

<x-alert type="warning" class="mb-5">Event data is sanitized. An event is not proof of an incident until it is investigated.</x-alert>
<x-card class="mb-5 p-4">
    <form method="get" action="{{ route('admin.security') }}" class="grid gap-3 md:grid-cols-[minmax(180px,1fr)_180px_180px_auto] md:items-end">
        <x-input label="Search" name="q" value="{{ request('q') }}" placeholder="Event or reason" />
        <x-select label="Severity" name="severity"><option value="">All severities</option>@foreach(['informational','low','medium','high','critical'] as $value)<option value="{{ $value }}" @selected(request('severity') === $value)>{{ ucfirst($value) }}</option>@endforeach</x-select>
        <x-select label="State" name="status"><option value="">All states</option>@foreach(['open','investigating','resolved','false_positive'] as $value)<option value="{{ $value }}" @selected(request('status') === $value)>{{ ucfirst(str_replace('_',' ', $value)) }}</option>@endforeach</x-select>
        <x-button type="submit" variant="secondary"><i data-lucide="filter" aria-hidden="true"></i>Filter</x-button>
    </form>
</x-card>

<x-card class="overflow-hidden">
    <x-table>
        <thead><tr class="border-b border-rentspace-line bg-rentspace-paper/60"><th class="px-5 py-3 font-semibold text-rentspace-muted">Time</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Event</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Context</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Severity</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Investigation</th></tr></thead>
        <tbody>
        @forelse($events as $event)
            @php $tone = in_array($event->severity,['high','critical']) ? 'danger' : ($event->severity === 'medium' ? 'warning' : 'neutral'); @endphp
            <tr class="border-b border-rentspace-line last:border-0 align-top">
                <td class="whitespace-nowrap px-5 py-5 text-sm text-rentspace-muted">{{ $event->created_at->format('Y-m-d H:i') }}</td>
                <td class="min-w-52 px-5 py-5"><p class="font-semibold">{{ $event->event_type }}</p><p class="mt-1 max-w-xs text-xs leading-5 text-rentspace-muted">{{ $event->reason }}</p></td>
                <td class="min-w-44 px-5 py-5 text-sm"><p>{{ $event->user?->email ?? 'Guest' }}</p><p class="mt-1 text-xs text-rentspace-muted">{{ $event->route }}</p></td>
                <td class="px-5 py-5"><x-status-badge :tone="$tone">{{ ucfirst($event->severity) }}</x-status-badge></td>
                <td class="min-w-[300px] px-5 py-4"><form method="post" action="{{ route('admin.security.update',$event) }}" class="grid gap-2">@csrf @method('PATCH')<x-select label="" name="incident_status">@foreach(['open','investigating','resolved','false_positive'] as $status)<option value="{{ $status }}" @selected($event->incident_status === $status)>{{ ucfirst(str_replace('_',' ', $status)) }}</option>@endforeach</x-select><x-input label="" name="investigation_notes" maxlength="2000" value="{{ $event->investigation_notes }}" placeholder="Investigation note" /><x-button type="submit" variant="secondary">Update</x-button></form></td>
            </tr>
        @empty
            <tr><td colspan="5"><x-empty-state title="No matching security events" description="Adjust filters or verify events are being recorded." /></td></tr>
        @endforelse
        </tbody>
    </x-table>
</x-card>
@if($events->hasPages())<div class="mt-6">{{ $events->links() }}</div>@endif
@endsection