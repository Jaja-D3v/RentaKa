@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Operations" title="Leases" description="Review active and historical tenant leases." />
<x-card class="overflow-hidden">
    <x-table>
        <thead><tr class="border-b border-rentspace-line bg-rentspace-paper/60"><th class="px-5 py-3 font-semibold text-rentspace-muted">Tenant</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Unit</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Term</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Rent</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Status</th><th class="px-5 py-3"></th></tr></thead>
        <tbody>
        @forelse($leases as $lease)
            <tr class="border-b border-rentspace-line last:border-0"><td class="px-5 py-4 font-semibold">{{ $lease->tenant->name }}</td><td class="px-5 py-4 text-sm">{{ $lease->unit->unit_code }} · {{ $lease->unit->property->name }}</td><td class="whitespace-nowrap px-5 py-4 text-sm text-rentspace-muted">{{ $lease->start_date }} — {{ $lease->end_date }}</td><td class="px-5 py-4 font-semibold">₱{{ number_format($lease->monthly_rent_centavos/100,2) }}</td><td class="px-5 py-4"><x-status-badge :tone="$lease->status === 'active' ? 'success' : 'neutral'">{{ ucfirst($lease->status) }}</x-status-badge></td><td class="px-5 py-4"><a href="{{ route('landlord.leases.show',$lease) }}" class="text-sm font-semibold text-rentspace-green">View</a></td></tr>
        @empty
            <tr><td colspan="6"><x-empty-state title="No leases" description="Activated leases will appear here." /></td></tr>
        @endforelse
        </tbody>
    </x-table>
</x-card>
@if($leases->hasPages())<div class="mt-6">{{ $leases->links() }}</div>@endif
@endsection
