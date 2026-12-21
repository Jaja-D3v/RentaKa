@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Utility billing" title="Meters & rates" description="Manage water and electricity meters, starting readings, and the rates that future bills will use.">
    <x-slot:actions><a href="#add-meter" class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-rentspace-green px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#124936]"><i data-lucide="plus" aria-hidden="true"></i>Add meter</a></x-slot:actions>
</x-page-header>

@if($errors->any())<x-alert type="danger" class="mb-5">Please review the utility details and try again.</x-alert>@endif

<div class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
    <div class="grid h-fit gap-6">
        <x-card id="add-meter" class="p-5">
            <div class="mb-5 flex items-center gap-3"><div class="grid size-10 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="gauge" aria-hidden="true"></i></div><div><h2 class="font-semibold">Add utility meter</h2><p class="mt-1 text-sm text-rentspace-muted">A starting reading is required and is never assumed to be zero.</p></div></div>
            <form method="post" action="{{ route('landlord.utilities.meters.store') }}" class="grid gap-4">@csrf
                <x-select label="Utility" name="meter_type" required><option value="water" @selected(old('meter_type') === 'water')>Water (m³)</option><option value="electricity" @selected(old('meter_type') === 'electricity')>Electricity (kWh)</option></x-select>
                <x-select label="Property" name="property_id" required><option value="">Select property</option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected((int) old('property_id') === $property->id)>{{ $property->name }}</option>@endforeach</x-select>
                <x-select label="Apartment / room" name="apartment_unit_id" required><option value="">Select unit</option>@foreach($units as $unit)<option value="{{ $unit->id }}" @selected((int) old('apartment_unit_id') === $unit->id)>{{ $unit->unit_code }}</option>@endforeach</x-select>
                <x-input label="Meter identifier" name="meter_identifier" value="{{ old('meter_identifier') }}" maxlength="80" required />
                <x-input label="Serial number (optional)" name="serial_number" value="{{ old('serial_number') }}" maxlength="120" />
                <div class="grid gap-4 sm:grid-cols-2"><x-input label="Initial reading" name="initial_reading" type="number" step="0.001" min="0" value="{{ old('initial_reading') }}" required /><x-input label="Initial reading date" name="initial_reading_date" type="date" value="{{ old('initial_reading_date', now()->toDateString()) }}" required /></div>
                <x-input label="Installation date (optional)" name="installation_date" type="date" value="{{ old('installation_date') }}" />
                <x-button type="submit">Save meter</x-button>
            </form>
        </x-card>
        <x-card class="p-5">
            <div class="mb-5 flex items-center gap-3"><div class="grid size-10 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="philippine-peso" aria-hidden="true"></i></div><div><h2 class="font-semibold">Configure rate</h2><p class="mt-1 text-sm text-rentspace-muted">Unit overrides property; property overrides your default.</p></div></div>
            <form method="post" action="{{ route('landlord.utilities.rates.store') }}" class="grid gap-4">@csrf
                <div class="grid gap-4 sm:grid-cols-2"><x-select label="Utility" name="meter_type" required><option value="water">Water</option><option value="electricity">Electricity</option></x-select><x-select label="Applies to" name="scope" required><option value="default">Landlord default</option><option value="property">Property</option><option value="unit">Unit</option></x-select></div>
                <x-select label="Property (for property scope)" name="property_id"><option value="">None</option>@foreach($properties as $property)<option value="{{ $property->id }}">{{ $property->name }}</option>@endforeach</x-select>
                <x-select label="Unit (for unit scope)" name="apartment_unit_id"><option value="">None</option>@foreach($units as $unit)<option value="{{ $unit->id }}">{{ $unit->unit_code }}</option>@endforeach</x-select>
                <div class="grid gap-4 sm:grid-cols-2"><x-input label="Rate per unit (PHP)" name="rate_per_unit" type="number" step="0.0001" min="0.0001" required /><x-input label="Effective from" name="effective_from" type="date" value="{{ now()->toDateString() }}" required /></div>
                <x-button type="submit" variant="secondary">Save rate</x-button>
            </form>
        </x-card>
    </div>

    <section class="grid gap-6">
        <x-card class="p-5"><form method="get" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] sm:items-end"><x-select label="Property" name="property_id"><option value="">All properties</option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected((int)($filters['property_id'] ?? 0) === $property->id)>{{ $property->name }}</option>@endforeach</x-select><x-select label="Unit" name="apartment_unit_id"><option value="">All units</option>@foreach($units as $unit)<option value="{{ $unit->id }}" @selected((int)($filters['apartment_unit_id'] ?? 0) === $unit->id)>{{ $unit->unit_code }}</option>@endforeach</x-select><x-button type="submit" variant="secondary">Filter</x-button></form></x-card>
        <div class="grid gap-4" aria-label="Utility meter list">
            @forelse($meters as $meter)
                <x-card class="overflow-hidden"><div class="flex flex-col gap-4 border-b border-rentspace-line p-5 sm:flex-row sm:items-start sm:justify-between"><div class="flex min-w-0 gap-3"><div class="grid size-11 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="{{ $meter->meter_type === 'water' ? 'waves' : 'zap' }}" aria-hidden="true"></i></div><div class="min-w-0"><h2 class="truncate font-semibold">{{ $meter->meter_identifier }}</h2><p class="mt-1 text-sm text-rentspace-muted">{{ ucfirst($meter->meter_type) }} · {{ $meter->property->name }} · Unit {{ $meter->unit->unit_code }}</p><p class="mt-1 text-xs text-rentspace-muted">Starting reading: {{ $meter->initial_reading }} {{ $meter->measurement_unit }} on {{ $meter->initial_reading_date->format('M j, Y') }}</p></div></div><x-status-badge :tone="$meter->status === 'active' ? 'success' : 'neutral'">{{ ucfirst($meter->status) }}</x-status-badge></div><div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-end sm:justify-between"><p class="text-sm text-rentspace-muted">{{ $meter->resolvedRate ? 'Applicable rate: ₱'.number_format($meter->resolvedRate->rate_per_unit, 4).' per '.$meter->measurement_unit : 'No active rate configured' }}</p><div class="flex flex-wrap gap-2"><form method="post" action="{{ route('landlord.utilities.meters.update', $meter) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $meter->status === 'active' ? 'inactive' : 'active' }}"><button class="rounded-lg border border-rentspace-line px-3 py-2 text-sm font-semibold text-rentspace-ink transition hover:bg-rentspace-paper" type="submit">{{ $meter->status === 'active' ? 'Deactivate' : 'Activate' }}</button></form><details class="relative"><summary class="cursor-pointer rounded-lg border border-rentspace-line px-3 py-2 text-sm font-semibold text-rentspace-ink">Replace meter</summary><form method="post" action="{{ route('landlord.utilities.meters.replace', $meter) }}" class="absolute right-0 z-10 mt-2 grid w-72 gap-3 rounded-xl border border-rentspace-line bg-white p-4 shadow-rentspace-card">@csrf<x-input label="New identifier" name="meter_identifier" required /><x-input label="Initial reading" name="initial_reading" type="number" min="0" step="0.001" required /><x-input label="Reading date" name="initial_reading_date" type="date" value="{{ now()->toDateString() }}" required /><x-input label="Replacement date" name="replaced_on" type="date" value="{{ now()->toDateString() }}" required /><x-input label="Reason (optional)" name="reason" /><x-button type="submit">Confirm replacement</x-button></form></details></div></div></x-card>
            @empty <x-card><x-empty-state title="No meters yet" description="Add a water or electricity meter to establish its starting reading." /></x-card>
            @endforelse
        </div>
        @if($meters->hasPages()){{ $meters->links() }}@endif
        <x-card class="overflow-hidden"><div class="border-b border-rentspace-line px-5 py-4"><h2 class="font-semibold">Current configured rates</h2></div><div class="divide-y divide-rentspace-line">@forelse($configuredRates as $rate)<div class="flex items-center justify-between gap-4 px-5 py-4 text-sm"><div><p class="font-semibold">{{ ucfirst($rate->meter_type) }} · {{ $rate->scope_key }}</p><p class="mt-1 text-rentspace-muted">Effective {{ $rate->effective_from->format('M j, Y') }}</p></div><p class="font-semibold">₱{{ number_format($rate->rate_per_unit, 4) }}</p></div>@empty<div class="p-5 text-sm text-rentspace-muted">No utility rates configured.</div>@endforelse</div></x-card>
    </section>
</div>
@endsection
