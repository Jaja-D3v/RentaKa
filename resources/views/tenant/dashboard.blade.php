@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Tenant portal" title="Your rent and payments" description="Review open balances, submit payments, and track recent receipts.">
    <x-slot:actions>
        <a href="{{ route('tenant.maintenance') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-rentspace-line bg-white px-4 py-2 text-sm font-semibold transition hover:bg-rentspace-paper"><i data-lucide="wrench" aria-hidden="true"></i>Maintenance</a>
    </x-slot:actions>
</x-page-header>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Tenant payment overview">
    <x-stat-card label="Open invoices" value="{{ $invoices->count() }}" icon="receipt-text" detail="Invoices requiring attention" />
    <x-stat-card label="Open balance" value="₱{{ number_format($invoices->sum('balance_centavos') / 100, 2) }}" icon="circle-dollar-sign" detail="Across all open invoices" />
    <x-stat-card label="Confirmed payments" value="{{ $payments->count() }}" icon="badge-check" detail="Recent payment history" />
</section>

<section class="mt-6">
    <div class="mb-4 flex items-end justify-between"><div><p class="text-xs font-bold uppercase tracking-[0.16em] text-rentspace-green">Billing</p><h2 class="mt-1 text-xl font-semibold">Open invoices</h2></div></div>
    <div class="grid gap-4 lg:grid-cols-2">
        @forelse($invoices as $invoice)
            <x-card class="p-5 rentspace-enter">
                <div class="flex items-start justify-between gap-4">
                    <div><p class="text-sm font-medium text-rentspace-muted">Invoice</p><h3 class="mt-1 font-semibold">{{ $invoice->invoice_number }}</h3></div>
                    <x-status-badge tone="warning">Due {{ \Illuminate\Support\Carbon::parse($invoice->due_date)->format('M j') }}</x-status-badge>
                </div>
                <p class="mt-5 text-2xl font-semibold">₱{{ number_format($invoice->balance_centavos / 100, 2) }}</p>
                <div class="mt-5 grid gap-2 sm:grid-cols-2">
                    <form method="post" action="{{ route('tenant.invoices.gcash',$invoice) }}">@csrf<x-button type="submit" variant="secondary" class="w-full"><i data-lucide="credit-card" aria-hidden="true"></i>Pay with GCash</x-button></form>
                    <form method="post" action="{{ route('tenant.invoices.cash',$invoice) }}">@csrf<x-button type="submit" class="w-full"><i data-lucide="banknote" aria-hidden="true"></i>Request cash</x-button></form>
                </div>
                <a href="{{ route('tenant.invoices.show',$invoice) }}" class="mt-4 inline-flex text-sm font-semibold text-rentspace-green">View invoice details</a>
            </x-card>
        @empty
            <x-card class="lg:col-span-2"><x-empty-state title="You have no unpaid invoices" description="Open rent invoices will appear here." /></x-card>
        @endforelse
    </div>
</section>

<section class="mt-8 grid gap-6 lg:grid-cols-2">
    <x-card class="overflow-hidden">
        <div class="border-b border-rentspace-line px-5 py-4"><h2 class="font-semibold">Payment history</h2><p class="mt-1 text-sm text-rentspace-muted">Most recent confirmed payments</p></div>
        @forelse($payments as $payment)
            <div class="flex items-center gap-3 border-b border-rentspace-line px-5 py-4 last:border-0">
                <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-rentspace-lime/55 text-rentspace-green"><i data-lucide="circle-dollar-sign" aria-hidden="true"></i></div>
                <div class="min-w-0 flex-1"><p class="font-semibold">₱{{ number_format($payment->amount_centavos / 100, 2) }}</p><p class="text-xs text-rentspace-muted">{{ strtoupper($payment->method) }} · {{ optional($payment->paid_at)->format('M j, Y') }}</p></div>
                <x-status-badge tone="success">Paid</x-status-badge>
            </div>
        @empty
            <x-empty-state title="No confirmed payments" description="Payment history will appear after confirmation." />
        @endforelse
    </x-card>

    <x-card class="overflow-hidden">
        <div class="border-b border-rentspace-line px-5 py-4"><h2 class="font-semibold">Receipts</h2><p class="mt-1 text-sm text-rentspace-muted">Available payment records</p></div>
        @forelse($receipts as $receipt)
            <div class="flex items-center gap-3 border-b border-rentspace-line px-5 py-4 last:border-0">
                <div class="grid size-9 shrink-0 place-items-center rounded-lg bg-rentspace-paper text-rentspace-green"><i data-lucide="receipt-text" aria-hidden="true"></i></div>
                <p class="min-w-0 flex-1 truncate font-semibold">{{ $receipt->receipt_number }}</p>
                <a href="{{ route('receipts.tenant.download',$receipt) }}" class="text-sm font-semibold text-rentspace-green">Download PDF</a>
            </div>
        @empty
            <x-empty-state title="No receipts" description="Receipts are created after confirmed payment." />
        @endforelse
    </x-card>
</section>
@endsection