@extends('layouts.app')
@section('content')
<x-page-header eyebrow="Billing" title="Invoices" description="Review lease invoices and outstanding balances." />
<x-card class="overflow-hidden"><x-table><thead><tr class="border-b border-rentspace-line bg-rentspace-paper/60"><th class="px-5 py-3 font-semibold text-rentspace-muted">Invoice</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Tenant</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Due</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Total</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Balance</th><th class="px-5 py-3 font-semibold text-rentspace-muted">Status</th><th></th></tr></thead><tbody>
@forelse($invoices as $invoice)
@php $tone = $invoice->status === 'paid' ? 'success' : ($invoice->status === 'partially_paid' ? 'warning' : 'neutral'); @endphp
<tr class="border-b border-rentspace-line last:border-0"><td class="px-5 py-4 font-semibold">{{ $invoice->invoice_number }}</td><td class="px-5 py-4 text-sm">{{ $invoice->lease->tenant->name }}</td><td class="whitespace-nowrap px-5 py-4 text-sm text-rentspace-muted">{{ $invoice->due_date }}</td><td class="px-5 py-4 font-semibold">₱{{ number_format($invoice->total_centavos/100,2) }}</td><td class="px-5 py-4">₱{{ number_format($invoice->balance_centavos/100,2) }}</td><td class="px-5 py-4"><x-status-badge :tone="$tone">{{ ucfirst(str_replace('_',' ', $invoice->status)) }}</x-status-badge></td><td class="px-5 py-4"><a href="{{ route('landlord.invoices.show',$invoice) }}" class="text-sm font-semibold text-rentspace-green">View</a></td></tr>
@empty<tr><td colspan="7"><x-empty-state title="No invoices" description="Lease invoices will appear here." /></td></tr>
@endforelse
</tbody></x-table></x-card>
@if($invoices->hasPages())<div class="mt-6">{{ $invoices->links() }}</div>@endif
@endsection
