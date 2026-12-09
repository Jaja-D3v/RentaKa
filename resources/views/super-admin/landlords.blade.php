@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Administration" title="Landlord accounts" description="Approve, reject, suspend, or reactivate landlord workspaces." />

<x-card class="mb-5 p-4">
    <form method="get" action="{{ route('admin.landlords') }}" class="grid gap-3 sm:grid-cols-[220px_auto] sm:items-end">
        <x-select label="Status" name="status"><option value="">All statuses</option>@foreach(['pending','active','rejected','suspended'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</x-select>
        <x-button type="submit" variant="secondary"><i data-lucide="filter" aria-hidden="true"></i>Filter</x-button>
    </form>
</x-card>

<x-card class="overflow-hidden">
    <x-table>
        <thead><tr class="border-b border-rentspace-line bg-rentspace-paper/60"><th class="px-5 py-3 font-semibold text-rentspace-muted">Business</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Members</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Status</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Sensitive action</th></tr></thead>
        <tbody>
        @forelse($landlords as $landlord)
            @php $tone = $landlord->status === 'active' ? 'success' : ($landlord->status === 'suspended' ? 'danger' : 'neutral'); @endphp
            <tr class="border-b border-rentspace-line last:border-0 align-top"><td class="min-w-44 px-5 py-5 font-semibold">{{ $landlord->business_name }}</td><td class="min-w-56 px-5 py-5 text-sm text-rentspace-muted">{{ $landlord->members->pluck('user.email')->filter()->implode(', ') ?: '—' }}</td><td class="px-5 py-5"><x-status-badge :tone="$tone">{{ ucfirst($landlord->status) }}</x-status-badge></td><td class="min-w-[320px] px-5 py-4"><form method="post" action="{{ route('admin.landlords.update',$landlord) }}" class="grid gap-2 sm:grid-cols-[150px_minmax(160px,1fr)_auto]">@csrf @method('PATCH')<x-select label="" name="status"><option value="active">Approve/reactivate</option><option value="rejected">Reject</option><option value="suspended">Suspend</option></x-select><x-input label="" name="reason" maxlength="500" placeholder="Reason" /><x-button type="submit" variant="secondary" onclick="return confirm('Confirm this sensitive account action?')">Save</x-button></form></td></tr>
        @empty
            <tr><td colspan="4"><x-empty-state title="No landlord accounts" description="Accounts matching the selected filter will appear here." /></td></tr>
        @endforelse
        </tbody>
    </x-table>
</x-card>
@if($landlords->hasPages())<div class="mt-6">{{ $landlords->links() }}</div>@endif
@endsection