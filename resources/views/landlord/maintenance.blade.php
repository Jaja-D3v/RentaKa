@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Operations" title="Maintenance requests" description="Review tenant issues and record responses or resolutions." />

<section class="grid gap-4">
@forelse($requests as $request)
    @php
        $tone = in_array($request->status, ['resolved','closed']) ? 'success' : (in_array($request->status,['submitted','acknowledged','in_progress']) ? 'warning' : 'neutral');
    @endphp
    <x-card class="overflow-hidden rentspace-enter">
        <div class="border-b border-rentspace-line p-5">
            <div class="flex items-start justify-between gap-4">
                <div class="flex min-w-0 gap-3">
                    <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="wrench" aria-hidden="true"></i></div>
                    <div class="min-w-0"><h2 class="font-semibold">{{ $request->title }}</h2><p class="mt-1 text-sm leading-6 text-rentspace-muted">{{ $request->description }}</p></div>
                </div>
                <x-status-badge :tone="$tone">{{ ucfirst(str_replace('_',' ', $request->status)) }}</x-status-badge>
            </div>
        </div>
        <form class="grid gap-4 p-5" method="post" action="{{ route('landlord.maintenance.update',$request) }}">
            @csrf @method('PATCH')
            <div class="grid gap-4 md:grid-cols-3">
                <x-select label="Status" name="status">
                    @foreach(['submitted','acknowledged','in_progress','resolved','closed','rejected'] as $status)<option value="{{ $status }}" @selected($request->status === $status)>{{ ucfirst(str_replace('_',' ', $status)) }}</option>@endforeach
                </x-select>
                <label class="grid gap-2 text-sm font-semibold md:col-span-1" for="response-{{ $request->id }}"><span>Landlord response</span><textarea id="response-{{ $request->id }}" name="landlord_response" maxlength="4000" rows="3" class="rounded-lg border border-rentspace-line px-3 py-2 font-normal">{{ $request->landlord_response }}</textarea></label>
                <label class="grid gap-2 text-sm font-semibold md:col-span-1" for="resolution-{{ $request->id }}"><span>Resolution notes</span><textarea id="resolution-{{ $request->id }}" name="resolution_notes" maxlength="4000" rows="3" class="rounded-lg border border-rentspace-line px-3 py-2 font-normal">{{ $request->resolution_notes }}</textarea></label>
            </div>
            <div class="flex justify-end"><x-button type="submit">Save update</x-button></div>
        </form>
    </x-card>
@empty
    <x-card><x-empty-state title="No maintenance requests" description="Workspace requests will appear here." /></x-card>
@endforelse
</section>
@if($requests->hasPages())<div class="mt-6">{{ $requests->links() }}</div>@endif
@endsection