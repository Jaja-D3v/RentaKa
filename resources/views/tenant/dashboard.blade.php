@extends('layouts.app') @section('content')<section class="section">
    <p class="eyebrow">TENANT PORTAL</p>
    <h1>Your rent and payments</h1>
    <p><a href="{{ route('tenant.maintenance') }}">Submit or track maintenance →</a></p>
    <div class="grid">@forelse($invoices as $invoice)<article class="card">
            <h2>{{ $invoice->invoice_number }}</h2>
            <p>Due {{ $invoice->due_date }}</p>
            <p class="amount">₱{{ number_format($invoice->balance_centavos/100,2) }}</p>
            <form method="post" action="{{ route('tenant.invoices.gcash',$invoice) }}">@csrf<button class="button">Pay with GCash</button></form>
            <form method="post" action="{{ route('tenant.invoices.cash',$invoice) }}">@csrf<button>Request cash payment</button></form>
        </article>@empty<p>You have no unpaid invoices.</p>@endforelse</div>
</section>@endsection