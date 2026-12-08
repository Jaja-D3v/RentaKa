@extends('layouts.app') @section('content')<section class="section detail">
    <p class="eyebrow">{{ $listing->unit->property->city }}</p>
    <h1>{{ $listing->title }}</h1>
    <p>{{ $listing->description }}</p>
    <dl>
        <dt>Monthly rent</dt>
        <dd>₱{{ number_format($listing->unit->monthly_rent_centavos/100,2) }}</dd>
        <dt>Bedrooms</dt>
        <dd>{{ $listing->unit->bedrooms }}</dd>
        <dt>Address</dt>
        <dd>{{ $listing->unit->property->address }}</dd>
    </dl><a class="button" href="mailto:?subject={{ urlencode('Inquiry: '.$listing->title) }}">Inquire about this home</a>
</section>@endsection