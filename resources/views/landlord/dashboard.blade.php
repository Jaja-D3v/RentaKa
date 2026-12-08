@extends('layouts.app') @section('content')<section class="section">
    <p class="eyebrow">LANDLORD WORKSPACE</p>
    <h1>Operations at a glance</h1>
    <div class="stats">
        <div><b>{{ $units }}</b><span>Apartment units</span></div>
        <div><b>{{ $available }}</b><span>Available units</span></div>
        <div><b>₱{{ number_format($outstanding/100,2) }}</b><span>Outstanding balances</span></div>
    </div><a class="button" href="{{ route('landlord.properties') }}">Manage properties</a>
</section>@endsection