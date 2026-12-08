@extends('layouts.app') @section('content')<section class="hero">
    <p class="eyebrow">APARTMENT RENTALS, MADE SIMPLE</p>
    <h1>Find your <em>space.</em></h1>
    <p>Thoughtfully managed apartments for every next chapter.</p>
    <form class="search"><input name="city" value="{{ request('city') }}" placeholder="Search by city"><button>Search homes</button></form>
</section>
<section class="section">
    <p class="eyebrow">AVAILABLE NOW</p>
    <h2>Spaces worth coming home to.</h2>
    <div class="grid">@forelse($listings as $listing)<article class="card">
            <div class="placeholder">{{ $listing->unit->unit_type }}</div>
            <p class="eyebrow">{{ $listing->unit->property->city }}</p>
            <h3>{{ $listing->title }}</h3>
            <p>{{ $listing->unit->bedrooms }} bedrooms · ₱{{ number_format($listing->unit->monthly_rent_centavos/100,2) }}/month</p><a href="{{ route('listings.show',$listing) }}">View apartment →</a>
        </article>@empty<p>No available apartments match your search.</p>@endforelse</div>{{ $listings->links() }}
</section>@endsection