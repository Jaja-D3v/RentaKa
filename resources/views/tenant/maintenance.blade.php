@extends('layouts.app') @section('content')<section class="section">
    <h1>Maintenance requests</h1>
    <form class="form-grid" method="post">@csrf<input name="title" placeholder="What needs attention?" required><input name="category" placeholder="Category (e.g. plumbing)" required><select name="priority">
            <option value="normal">Normal</option>
            <option value="low">Low</option>
            <option value="high">High</option>
            <option value="emergency">Emergency</option>
        </select><textarea name="description" placeholder="Describe the issue" required></textarea><button class="button">Submit request</button></form>
    <div class="grid">@foreach($requests as $request)<article class="card">
            <h2>{{ $request->title }}</h2>
            <p>{{ ucfirst(str_replace('_',' ',$request->status)) }} · {{ $request->priority }}</p>
            <p>{{ $request->description }}</p>@if($request->landlord_response)<p><strong>Landlord:</strong> {{ $request->landlord_response }}</p>@endif
        </article>@endforeach</div>{{ $requests->links() }}
</section>@endsection