@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Operations" title="Maintenance requests" description="Review tenant issues and record responses or resolutions." />

<x-card class="mb-4 p-4"><form method="get" class="grid gap-3 sm:grid-cols-4"><x-select label="Status" name="status"><option value="">All statuses</option>@foreach(['submitted','acknowledged','in_progress','resolved','closed','rejected'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst(str_replace('_',' ', $status)) }}</option>@endforeach</x-select><x-select label="Priority" name="priority"><option value="">All priorities</option>@foreach(['low','normal','high','emergency'] as $priority)<option value="{{ $priority }}" @selected(request('priority')===$priority)>{{ ucfirst($priority) }}</option>@endforeach</x-select><x-select label="Property" name="property"><option value="">All properties</option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected((string)request('property')===(string)$property->id)>{{ $property->name }}</option>@endforeach</x-select><div class="flex items-end"><x-button type="submit" class="w-full">Apply filters</x-button></div></form></x-card>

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
            <div class="grid gap-4 md:grid-cols-4">
                <x-select label="Status" name="status">
                    @foreach(['submitted','acknowledged','in_progress','resolved','closed','rejected'] as $status)<option value="{{ $status }}" @selected($request->status === $status)>{{ ucfirst(str_replace('_',' ', $status)) }}</option>@endforeach
                </x-select>
                <x-select label="Priority" name="priority">@foreach(['low','normal','high','emergency'] as $priority)<option value="{{ $priority }}" @selected($request->priority === $priority)>{{ ucfirst($priority) }}</option>@endforeach</x-select>
                <label class="grid gap-2 text-sm font-semibold md:col-span-1" for="response-{{ $request->id }}"><span>Landlord response</span><textarea id="response-{{ $request->id }}" name="landlord_response" maxlength="4000" rows="3" class="rounded-lg border border-rentspace-line px-3 py-2 font-normal">{{ $request->landlord_response }}</textarea></label>
                <label class="grid gap-2 text-sm font-semibold md:col-span-1" for="resolution-{{ $request->id }}"><span>Resolution notes</span><textarea id="resolution-{{ $request->id }}" name="resolution_notes" maxlength="4000" rows="3" class="rounded-lg border border-rentspace-line px-3 py-2 font-normal">{{ $request->resolution_notes }}</textarea></label>
            </div>
            @if($request->attachments->isNotEmpty())<div class="flex flex-wrap gap-2" aria-label="Private supporting photos">@foreach($request->attachments as $attachment)<a class="rounded-lg border border-rentspace-line px-3 py-2 text-sm font-semibold text-rentspace-green" href="{{ route('media.maintenance.show', $attachment) }}">View attachment</a>@endforeach</div>@endif
            <div class="flex justify-end"><x-button type="submit">Save update</x-button></div>
        </form>
    </x-card>
@empty
    <x-card><x-empty-state title="No maintenance requests" description="Workspace requests will appear here." /></x-card>
@endforelse
</section>
@if($requests->hasPages())<div class="mt-6">{{ $requests->links() }}</div>@endif
@endsection
