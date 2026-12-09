@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Lease" title="Lease #{{ $lease->id }}" description="{{ $lease->tenant->name }} · {{ $lease->unit->unit_code }}">
    <x-slot:breadcrumbs><a href="{{ route('landlord.leases') }}">Leases</a><i data-lucide="chevron-right" class="size-3" aria-hidden="true"></i><span>Lease #{{ $lease->id }}</span></x-slot:breadcrumbs>
    <x-slot:actions><x-status-badge :tone="$lease->status === 'active' ? 'success' : 'neutral'">{{ ucfirst($lease->status) }}</x-status-badge></x-slot:actions>
</x-page-header>
<section class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
    <x-card class="overflow-hidden">
        <div class="border-b border-rentspace-line px-5 py-4"><h2 class="font-semibold">Invoices</h2></div>
        @forelse($lease->invoices as $invoice)
            <div class="flex items-center gap-4 border-b border-rentspace-line px-5 py-4 last:border-0"><div class="min-w-0 flex-1"><p class="font-semibold">{{ $invoice->invoice_number }}</p><p class="text-sm text-rentspace-muted">Due {{ $invoice->due_date }}</p></div><p class="font-semibold">₱{{ number_format($invoice->balance_centavos/100,2) }} due</p><a href="{{ route('landlord.invoices.show',$invoice) }}" class="text-sm font-semibold text-rentspace-green">View</a></div>
        @empty
            <x-empty-state title="No invoices" description="Invoices for this lease will appear here." />
        @endforelse
    </x-card>
    <x-card class="h-fit p-5"><h2 class="font-semibold">Lease terms</h2><dl class="mt-4 divide-y divide-rentspace-line border-y border-rentspace-line text-sm"><div class="flex justify-between py-3"><dt class="text-rentspace-muted">Tenant</dt><dd class="font-semibold">{{ $lease->tenant->name }}</dd></div><div class="flex justify-between py-3"><dt class="text-rentspace-muted">Unit</dt><dd class="font-semibold">{{ $lease->unit->unit_code }}</dd></div><div class="flex justify-between py-3"><dt class="text-rentspace-muted">Start</dt><dd>{{ $lease->start_date }}</dd></div><div class="flex justify-between py-3"><dt class="text-rentspace-muted">End</dt><dd>{{ $lease->end_date }}</dd></div><div class="flex justify-between py-3"><dt class="text-rentspace-muted">Due day</dt><dd>{{ $lease->due_day }}</dd></div><div class="flex justify-between py-3"><dt class="text-rentspace-muted">Monthly rent</dt><dd class="font-semibold">₱{{ number_format($lease->monthly_rent_centavos/100,2) }}</dd></div></dl></x-card>
</section>
@if($lease->status === 'active')
<x-card class="mt-6 p-5"><h2 class="font-semibold">Terminate lease</h2><p class="mt-1 text-sm text-rentspace-muted">Termination marks the unit available and preserves lease history.</p><form method="post" action="{{ route('landlord.leases.terminate',$lease) }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto] sm:items-end">@csrf<x-input label="Termination reason" name="reason" maxlength="1000" required /><x-button type="submit" variant="secondary" onclick="return confirm('Terminate this lease?')">Terminate</x-button></form></x-card>
@endif
@endsection
