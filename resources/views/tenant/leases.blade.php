@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Tenant portal" title="Your lease" description="Review current and historical lease information." />
<section class="grid gap-4">
@forelse($leases as $lease)
<x-card class="p-5">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div><p class="text-sm text-rentspace-muted">{{ $lease->unit->property->name }} · Unit {{ $lease->unit->unit_code }}</p><p class="mt-1 font-semibold">₱{{ number_format($lease->monthly_rent_centavos/100,2) }}/month</p></div>
        <div class="flex items-center gap-3"><x-status-badge :tone="$lease->status === 'active' ? 'success' : 'neutral'">{{ ucfirst($lease->status) }}</x-status-badge><a href="{{ route('tenant.leases.show',$lease) }}" class="text-sm font-semibold text-rentspace-green">View details</a></div>
    </div>
</x-card>
@empty
<x-card><x-empty-state title="No leases" description="Your lease information will appear after activation." /></x-card>
@endforelse
</section>
@if($leases->hasPages())<div class="mt-6">{{ $leases->links() }}</div>@endif
@endsection
