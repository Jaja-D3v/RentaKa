@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Tenant portal" title="Maintenance requests" description="Submit an issue and follow its current status." />

<div class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
    <x-card class="h-fit p-5 rentspace-enter">
        <div class="mb-5"><h2 class="font-semibold">Create a request</h2><p class="mt-1 text-sm text-rentspace-muted">Describe the issue for your landlord</p></div>
        <form class="grid gap-4" method="post" action="{{ route('tenant.maintenance') }}" enctype="multipart/form-data">
            @csrf
            <x-input label="Request title" name="title" maxlength="150" required />
            <x-input label="Category" name="category" maxlength="60" placeholder="e.g. plumbing" required />
            <x-select label="Priority" name="priority">
                <option value="low">Low</option><option value="normal" selected>Normal</option><option value="high">High</option><option value="emergency">Emergency</option>
            </x-select>
            <label class="grid gap-2 text-sm font-semibold" for="description"><span>Description</span><textarea id="description" name="description" maxlength="4000" rows="5" required class="rounded-lg border border-rentspace-line px-3 py-2 font-normal"></textarea></label>
            <label class="grid gap-2 text-sm font-semibold" for="attachments"><span>Supporting photos <span class="font-normal text-rentspace-muted">(optional, up to 5)</span></span><input id="attachments" name="attachments[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="rounded-lg border border-rentspace-line bg-white px-3 py-2 font-normal"></label>
            @if($errors->any())<x-alert type="danger">Review the form values and try again.</x-alert>@endif
            <x-button type="submit"><i data-lucide="send" aria-hidden="true"></i>Submit request</x-button>
        </form>
    </x-card>

    <section class="grid gap-4" aria-label="Tenant maintenance requests">
        @forelse($requests as $request)
            @php $tone = in_array($request->status,['resolved','closed']) ? 'success' : (in_array($request->status,['submitted','acknowledged','in_progress']) ? 'warning' : 'neutral'); @endphp
            <x-card class="p-5 rentspace-enter">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex min-w-0 gap-3"><div class="grid size-10 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="wrench" aria-hidden="true"></i></div><div class="min-w-0"><h2 class="font-semibold">{{ $request->title }}</h2><p class="mt-1 text-sm text-rentspace-muted">{{ $request->description }}</p></div></div>
                    <x-status-badge :tone="$tone">{{ ucfirst(str_replace('_',' ', $request->status)) }}</x-status-badge>
                </div>
                @if($request->landlord_response)<div class="mt-4 rounded-lg border border-rentspace-line bg-rentspace-paper/60 p-4"><p class="text-xs font-bold uppercase tracking-wider text-rentspace-muted">Landlord response</p><p class="mt-2 text-sm">{{ $request->landlord_response }}</p></div>@endif
                @if($request->attachments->isNotEmpty())<div class="mt-4 flex flex-wrap gap-2" aria-label="Private supporting photos">@foreach($request->attachments as $attachment)<a class="rounded-lg border border-rentspace-line px-3 py-2 text-sm font-semibold text-rentspace-green" href="{{ route('media.maintenance.show', $attachment) }}">View attachment</a>@endforeach</div>@endif
            </x-card>
        @empty
            <x-card><x-empty-state title="No maintenance requests" description="Your submitted issues will appear here." /></x-card>
        @endforelse
        @if($requests->hasPages())<div>{{ $requests->links() }}</div>@endif
    </section>
</div>
@endsection
