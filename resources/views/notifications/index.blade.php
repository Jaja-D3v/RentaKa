@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Account" title="Notifications" description="Actual account activity and payment updates." >
<x-slot:actions><form method="post" action="{{ route('notifications.read-all') }}">@csrf<x-button type="submit" variant="secondary">Mark all read</x-button></form></x-slot:actions>
</x-page-header>
<x-card class="overflow-hidden">
@forelse($notifications as $notification)
@php $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true); @endphp
<div class="flex items-center gap-4 border-b border-rentspace-line px-5 py-4 last:border-0">
<div class="grid size-10 shrink-0 place-items-center rounded-lg {{ $notification->read_at ? 'bg-rentspace-paper text-rentspace-muted' : 'bg-rentspace-lime/55 text-rentspace-green' }}"><i data-lucide="bell" aria-hidden="true"></i></div>
<div class="min-w-0 flex-1"><p class="font-semibold">{{ $data['title'] ?? 'Notification' }}</p><p class="mt-1 text-sm text-rentspace-muted">{{ $data['body'] ?? '' }}</p><p class="mt-1 text-xs text-rentspace-muted">{{ $notification->created_at?->diffForHumans() }}</p></div>
@if(!$notification->read_at)<form method="post" action="{{ route('notifications.read',$notification->id) }}">@csrf @method('PATCH')<x-button type="submit" variant="ghost">Mark read</x-button></form>@else<x-status-badge>Read</x-status-badge>@endif
</div>
@empty
<x-empty-state title="No notifications" description="Account activity will appear here." />
@endforelse
</x-card>
@if($notifications->hasPages())<div class="mt-6">{{ $notifications->links() }}</div>@endif
@endsection
