@extends('layouts.app') @section('content')<section class="section">
    <p class="eyebrow">SUPER ADMIN</p>
    <h1>Platform overview</h1>
    <div class="stats">
        <div><b>{{ $landlords }}</b><span>Landlord workspaces</span></div>
        <div><b>{{ $units }}</b><span>Apartment units</span></div>
        <div><b>₱{{ number_format($collections/100,2) }}</b><span>Recorded rental volume</span></div>
    </div>
    <p class="notice">Platform transaction volume is not platform revenue.</p>
</section>@endsection