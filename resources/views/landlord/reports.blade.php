@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Analytics" title="Reports" description="Actual workspace totals generated from lease, invoice, payment, unit, and maintenance records." />
<x-card class="mb-5 p-4">
<form method="get" action="{{ route('landlord.reports') }}" class="grid gap-3 md:grid-cols-6 md:items-end">
<x-input label="From" name="from" type="date" value="{{ $filters['from'] ?? '' }}" />
<x-input label="To" name="to" type="date" value="{{ $filters['to'] ?? '' }}" />
<x-select label="Property" name="property_id"><option value="">All properties</option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected(($filters['property_id'] ?? null) == $property->id)>{{ $property->name }}</option>@endforeach</x-select>
<x-select label="Payment status" name="payment_status"><option value="">All statuses</option>@foreach(['pending','paid','failed','reversed'] as $status)<option value="{{ $status }}" @selected(($filters['payment_status'] ?? null) === $status)>{{ ucfirst($status) }}</option>@endforeach</x-select>
<x-select label="Lease status" name="lease_status"><option value="">All lease statuses</option>@foreach(['active','terminated','pending'] as $status)<option value="{{ $status }}" @selected(($filters['lease_status'] ?? null) === $status)>{{ ucfirst($status) }}</option>@endforeach</x-select>
<div class="flex gap-2"><x-button type="submit" variant="secondary">Filter</x-button><a href="{{ route('landlord.reports.export', request()->query()) }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-rentspace-line bg-white px-4 py-2 text-sm font-semibold">CSV</a></div>
</form>
</x-card>
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
<x-stat-card label="Total units" value="{{ $units }}" icon="building-2" detail="{{ $available }} available" />
<x-stat-card label="Occupied units" value="{{ $occupied }}" icon="users" detail="{{ $units > 0 ? (int) round(($occupied/$units)*100) : 0 }}% of units" />
<x-stat-card label="Outstanding balances" value="₱{{ number_format($outstanding/100,2) }}" icon="receipt-text" />
<x-stat-card label="Paid this month" value="₱{{ number_format($paidThisMonth/100,2) }}" icon="circle-dollar-sign" detail="{{ now()->format('F Y') }}" />
</section>
<section class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
<x-card class="p-5"><div class="flex items-center justify-between"><div><h2 class="font-semibold">Monthly collections</h2><p class="mt-1 text-sm text-rentspace-muted">Confirmed payments in the recent period</p></div></div><div class="mt-6 space-y-4">@forelse($monthlyCollections as $month=>$amount)<div><div class="mb-2 flex justify-between text-sm"><span class="text-rentspace-muted">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m',$month)->format('M Y') }}</span><span class="font-semibold">₱{{ number_format($amount/100,2) }}</span></div><div class="h-2 overflow-hidden rounded-full bg-rentspace-paper">@php $max = max(1,$monthlyCollections->max()); @endphp<div class="h-full rounded-full bg-rentspace-green" style="width: {{ min(100,($amount/$max)*100) }}%"></div></div></div>@empty<x-empty-state title="No collection history" description="Confirmed payments will produce this report." />@endforelse</div></x-card>
<div class="grid gap-4"><x-card class="p-5"><p class="text-sm text-rentspace-muted">Potential monthly rent</p><p class="mt-2 text-2xl font-semibold">₱{{ number_format($totalPotentialMonthlyRent/100,2) }}</p></x-card><x-card class="p-5"><p class="text-sm text-rentspace-muted">Pending cash payments</p><p class="mt-2 text-2xl font-semibold">{{ $pendingCash }}</p></x-card><x-card class="p-5"><p class="text-sm text-rentspace-muted">Open maintenance</p><p class="mt-2 text-2xl font-semibold">{{ $maintenanceOpen }}</p></x-card></div>
</section>
@endsection
