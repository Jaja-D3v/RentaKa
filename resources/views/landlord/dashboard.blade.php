@extends('layouts.app')

@section('content')
@php
    $landlordId = request()->attributes->get('landlord_id');
    $occupied = max(0, $units - $available);
    $occupancyRate = $units > 0 ? (int) round(($occupied / $units) * 100) : 0;
    $monthlyIncome = \App\Models\Payment::where('landlord_id', $landlordId)
        ->where('status', 'paid')
        ->where('paid_at', '>=', now()->startOfMonth())
        ->sum('amount_centavos');
    $pendingPayments = \App\Models\Payment::where('landlord_id', $landlordId)
        ->where('status', 'pending')
        ->count();
    $maintenanceOpen = \App\Models\MaintenanceRequest::where('landlord_id', $landlordId)
        ->whereIn('status', ['submitted', 'acknowledged', 'in_progress'])
        ->count();
    $recentMaintenance = \App\Models\MaintenanceRequest::where('landlord_id', $landlordId)
        ->latest()
        ->limit(4)
        ->get();
    $recentPayments = \App\Models\Payment::where('landlord_id', $landlordId)
        ->latest('updated_at')
        ->limit(4)
        ->get();
@endphp

<x-page-header
    eyebrow="Landlord workspace"
    title="Operations overview"
    description="Monitor portfolio occupancy, collections, and open operational work."
>
    <x-slot:actions>
        <a href="{{ route('landlord.properties') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-rentspace-green px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#124936]">
            <i data-lucide="plus" aria-hidden="true"></i>
            Manage properties
        </a>
    </x-slot:actions>
</x-page-header>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Portfolio statistics">
    <x-stat-card label="Apartment units" value="{{ $units }}" icon="building-2" detail="{{ $available }} available" />
    <x-stat-card label="Occupancy" value="{{ $occupancyRate }}%" icon="chart-no-axes-combined" detail="{{ $occupied }} of {{ $units }} units occupied" />
    <x-stat-card label="Outstanding invoices" value="₱{{ number_format($outstanding / 100, 2) }}" icon="receipt-text" detail="Current open balances" />
    <x-stat-card label="Income this month" value="₱{{ number_format($monthlyIncome / 100, 2) }}" icon="circle-dollar-sign" detail="{{ now()->format('F Y') }}" />
</section>

<section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(280px,.45fr)]">
    <x-card class="overflow-hidden rentspace-enter rentspace-enter-delay">
        <div class="border-b border-rentspace-line px-5 py-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-rentspace-ink">Occupancy overview</h2>
                    <p class="mt-1 text-sm text-rentspace-muted">Current unit availability</p>
                </div>
                <x-status-badge tone="{{ $occupancyRate >= 80 ? 'success' : 'neutral' }}">{{ $occupancyRate }}% occupied</x-status-badge>
            </div>
        </div>
        <div class="px-5 py-6">
            <div class="grid gap-6 sm:grid-cols-[1fr_180px] sm:items-center">
                <div>
                    <div class="h-3 overflow-hidden rounded-full bg-rentspace-paper">
                        <div class="h-full rounded-full bg-rentspace-green transition-[width] duration-500" style="width: {{ $occupancyRate }}%"></div>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-rentspace-muted">Occupied</p>
                            <p class="mt-1 text-xl font-semibold">{{ $occupied }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-rentspace-muted">Available</p>
                            <p class="mt-1 text-xl font-semibold">{{ $available }}</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-xl border border-rentspace-line bg-rentspace-paper/60 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-rentspace-muted">Portfolio</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $units }}</p>
                    <p class="mt-1 text-sm text-rentspace-muted">total units</p>
                </div>
            </div>
        </div>
    </x-card>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
        <x-card class="p-5 rentspace-enter rentspace-enter-delay">
            <div class="flex items-center justify-between">
                <div class="grid size-10 place-items-center rounded-lg bg-[#FFF4CE] text-[#7A5A10]"><i data-lucide="clock-3" aria-hidden="true"></i></div>
                <x-status-badge tone="{{ $pendingPayments > 0 ? 'warning' : 'neutral' }}">{{ $pendingPayments }} pending</x-status-badge>
            </div>
            <p class="mt-5 text-sm font-medium text-rentspace-muted">Pending payments</p>
            <p class="mt-1 text-2xl font-semibold">{{ $pendingPayments }}</p>
        </x-card>
        <x-card class="p-5 rentspace-enter rentspace-enter-delay">
            <div class="flex items-center justify-between">
                <div class="grid size-10 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="wrench" aria-hidden="true"></i></div>
                <x-status-badge tone="{{ $maintenanceOpen > 0 ? 'warning' : 'success' }}">{{ $maintenanceOpen }} open</x-status-badge>
            </div>
            <p class="mt-5 text-sm font-medium text-rentspace-muted">Maintenance requests</p>
            <p class="mt-1 text-2xl font-semibold">{{ $maintenanceOpen }}</p>
        </x-card>
    </div>
</section>

<section class="mt-6 grid gap-6 lg:grid-cols-2">
    <x-card class="overflow-hidden rentspace-enter">
        <div class="flex items-center justify-between border-b border-rentspace-line px-5 py-4">
            <div>
                <h2 class="font-semibold">Recent maintenance</h2>
                <p class="mt-1 text-sm text-rentspace-muted">Latest workspace requests</p>
            </div>
            <a href="{{ route('landlord.maintenance') }}" class="text-sm font-semibold text-rentspace-green">View all</a>
        </div>
        @forelse($recentMaintenance as $request)
            <div class="flex items-center gap-3 border-b border-rentspace-line px-5 py-4 last:border-0">
                <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-rentspace-paper text-rentspace-green"><i data-lucide="wrench" aria-hidden="true"></i></div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ $request->title }}</p>
                    <p class="mt-0.5 text-xs text-rentspace-muted">{{ ucfirst(str_replace('_', ' ', $request->status)) }} · {{ $request->created_at->format('M j') }}</p>
                </div>
            </div>
        @empty
            <x-empty-state title="No maintenance requests" description="New tenant requests will appear here." />
        @endforelse
    </x-card>

    <x-card class="overflow-hidden rentspace-enter rentspace-enter-delay">
        <div class="flex items-center justify-between border-b border-rentspace-line px-5 py-4">
            <div>
                <h2 class="font-semibold">Recent payments</h2>
                <p class="mt-1 text-sm text-rentspace-muted">Latest payment activity</p>
            </div>
        </div>
        @forelse($recentPayments as $payment)
            <div class="flex items-center gap-3 border-b border-rentspace-line px-5 py-4 last:border-0">
                <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="circle-dollar-sign" aria-hidden="true"></i></div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold">₱{{ number_format($payment->amount_centavos / 100, 2) }}</p>
                    <p class="mt-0.5 text-xs text-rentspace-muted">{{ ucfirst($payment->method) }} · {{ ucfirst($payment->status) }} · {{ optional($payment->updated_at)->format('M j') }}</p>
                </div>
                <x-status-badge tone="{{ $payment->status === 'paid' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'neutral') }}">{{ ucfirst($payment->status) }}</x-status-badge>
            </div>
        @empty
            <x-empty-state title="No payment activity" description="Confirmed and pending payments will appear here." />
        @endforelse
    </x-card>
</section>
@endsection