@extends('layouts.app') @section('content')<section class="section">
    <h1>Properties</h1>
    <form class="form-grid" method="post">@csrf<input name="name" placeholder="Property name" required><input name="address" placeholder="Address" required><input name="city" placeholder="City" required><textarea name="description" placeholder="Description"></textarea><button class="button">Add property</button></form>
    <div class="grid">@foreach($properties as $property)<article class="card">
            <h2>{{ $property->name }}</h2>
            <p>{{ $property->address }}, {{ $property->city }}</p>
            <p>{{ $property->units_count }} units</p>
            <form method="post" action="{{ url('/landlord/properties/'.$property->id.'/units') }}">@csrf<input name="unit_code" placeholder="Unit code" required><input name="monthly_rent" type="number" step=".01" placeholder="Monthly rent" required><input name="bedrooms" type="number" placeholder="Bedrooms"><button>Add unit</button></form>
        </article>@endforeach</div>{{ $properties->links() }}
</section>@endsection