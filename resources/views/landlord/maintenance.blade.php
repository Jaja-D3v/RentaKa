@extends('layouts.app') @section('content')<section class="section">
    <h1>Maintenance requests</h1>@forelse($requests as $request)<article class="card">
        <h2>{{ $request->title }}</h2>
        <p>{{ $request->description }}</p>
        <form method="post" action="{{ route('landlord.maintenance.update',$request) }}">@csrf @method('PATCH')<select name="status">@foreach(['submitted','acknowledged','in_progress','resolved','closed','rejected'] as $status)<option value="{{ $status }}" @selected($request->status===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>@endforeach</select><textarea name="landlord_response" placeholder="Response">{{ $request->landlord_response }}</textarea><textarea name="resolution_notes" placeholder="Resolution notes">{{ $request->resolution_notes }}</textarea><button class="button">Update</button></form>
    </article>@empty<p>No maintenance requests.</p>@endforelse{{ $requests->links() }}
</section>@endsection