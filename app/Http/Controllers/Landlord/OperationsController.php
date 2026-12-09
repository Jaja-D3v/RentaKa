<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OperationsController extends Controller
{
    public function property(Request $request, Property $property)
    {
        abort_unless($property->landlord_id === $request->attributes->get('landlord_id'), 404);
        $property->load(['units.listing', 'units.images', 'units' => fn ($query) => $query->latest()]);
        $leases = Lease::where('landlord_id', $property->landlord_id)
            ->whereHas('unit', fn ($query) => $query->where('property_id', $property->id))
            ->with('tenant', 'unit')
            ->latest()
            ->get();
        return view('landlord.property-detail', compact('property', 'leases'));
    }

    public function leases(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $leases = Lease::where('landlord_id', $landlordId)->with('tenant', 'unit.property')->latest()->paginate(20)->withQueryString();
        return view('landlord.leases', compact('leases'));
    }

    public function lease(Request $request, Lease $lease)
    {
        abort_unless($lease->landlord_id === $request->attributes->get('landlord_id'), 404);
        $lease->load('tenant', 'unit.property', 'invoices');
        return view('landlord.lease-detail', compact('lease'));
    }

    public function invoices(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $invoices = Invoice::where('landlord_id', $landlordId)
            ->with('lease.tenant', 'lease.unit.property')
            ->latest('issue_date')
            ->paginate(20)
            ->withQueryString();
        return view('landlord.invoices', compact('invoices'));
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->landlord_id === $request->attributes->get('landlord_id'), 404);
        $invoice->load('lease.tenant', 'lease.unit.property', 'allocations');
        $payments = Payment::where('landlord_id', $invoice->landlord_id)
            ->whereHas('allocations', fn ($query) => $query->where('invoice_id', $invoice->id))
            ->latest()
            ->get();
        return view('landlord.invoice-detail', compact('invoice', 'payments'));
    }

    public function reports(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $filters = $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'property_id' => 'nullable|integer',
            'payment_status' => 'nullable|in:pending,paid,failed,reversed',
            'lease_status' => 'nullable|in:active,terminated,pending',
        ]);
        $propertyQuery = \App\Models\Property::where('landlord_id', $landlordId);
        $properties = $propertyQuery->orderBy('name')->get(['id','name']);
        $unitIds = null;
        if (!empty($filters['property_id'])) {
            abort_unless($properties->contains('id', (int)$filters['property_id']), 404);
            $unitIds = \App\Models\ApartmentUnit::where('landlord_id', $landlordId)->where('property_id', $filters['property_id'])->pluck('id');
        }
        $unitQuery = \App\Models\ApartmentUnit::where('landlord_id', $landlordId);
        if ($unitIds !== null) $unitQuery->whereIn('id', $unitIds);
        $units = (clone $unitQuery)->count();
        $available = (clone $unitQuery)->where('availability_status', 'available')->count();
        $occupied = $units - $available;
        $totalPotentialMonthlyRent = (clone $unitQuery)->sum('monthly_rent_centavos');
        $invoiceQuery = Invoice::where('landlord_id', $landlordId);
        if ($unitIds !== null) $invoiceQuery->whereHas('lease', fn ($q) => $q->whereIn('apartment_unit_id', $unitIds));
        if (!empty($filters['lease_status'])) $invoiceQuery->whereHas('lease', fn ($q) => $q->where('status', $filters['lease_status']));
        $outstanding = (clone $invoiceQuery)->sum('balance_centavos');
        $paymentQuery = Payment::where('landlord_id', $landlordId);
        if (!empty($filters['payment_status'])) $paymentQuery->where('status', $filters['payment_status']);
        if (!empty($filters['from'])) $paymentQuery->where('created_at', '>=', $filters['from']);
        if (!empty($filters['to'])) $paymentQuery->where('created_at', '<=', $filters['to'].' 23:59:59');
        if ($unitIds !== null) $paymentQuery->whereHas('allocations.invoice.lease.unit', fn ($q) => $q->whereIn('apartment_units.id', $unitIds));
        if (!empty($filters['lease_status'])) $paymentQuery->whereHas('allocations.invoice.lease', fn ($q) => $q->where('status', $filters['lease_status']));
        $paidThisMonth = (clone $paymentQuery)->where('status', 'paid')->where('paid_at', '>=', now()->startOfMonth())->sum('amount_centavos');
        $pendingCash = (clone $paymentQuery)->where('status', 'pending')->where('method', 'cash')->count();
        $maintenanceQuery = MaintenanceRequest::where('landlord_id', $landlordId)->whereIn('status', ['submitted', 'acknowledged', 'in_progress']);
        if ($unitIds !== null) $maintenanceQuery->whereIn('apartment_unit_id', $unitIds);
        $maintenanceOpen = $maintenanceQuery->count();
        $monthlyCollections = (clone $paymentQuery)
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get(['amount_centavos', 'paid_at'])
            ->groupBy(fn ($payment) => $payment->paid_at->format('Y-m'))
            ->map(fn ($payments) => $payments->sum('amount_centavos'))
            ->sortKeys();
        $properties = $properties;
        return view('landlord.reports', compact('units', 'available', 'occupied', 'totalPotentialMonthlyRent', 'outstanding', 'paidThisMonth', 'pendingCash', 'maintenanceOpen', 'monthlyCollections', 'properties', 'filters'));
    }

    public function export(Request $request)
    {
        $landlordId = $request->attributes->get('landlord_id');
        $filters = $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'property_id' => 'nullable|integer',
            'payment_status' => 'nullable|in:pending,paid,failed,reversed',
            'lease_status' => 'nullable|in:active,terminated,pending',
        ]);
        $unitIds = null;
        if (!empty($filters['property_id'])) {
            $belongs = \App\Models\Property::where('landlord_id', $landlordId)->whereKey($filters['property_id'])->exists();
            abort_unless($belongs, 404);
            $unitIds = \App\Models\ApartmentUnit::where('landlord_id', $landlordId)->where('property_id', $filters['property_id'])->pluck('id');
        }
        $payments = Payment::where('landlord_id', $landlordId)
            ->with('allocations.invoice.lease.tenant', 'allocations.invoice.lease.unit.property')
            ->when(!empty($filters['payment_status']), fn ($q) => $q->where('status', $filters['payment_status']))
            ->when(!empty($filters['from']), fn ($q) => $q->where('created_at', '>=', $filters['from']))
            ->when(!empty($filters['to']), fn ($q) => $q->where('created_at', '<=', $filters['to'].' 23:59:59'))
            ->when($unitIds !== null, fn ($q) => $q->whereHas('allocations.invoice.lease.unit', fn ($unit) => $unit->whereIn('apartment_units.id', $unitIds)))
            ->when(!empty($filters['lease_status']), fn ($q) => $q->whereHas('allocations.invoice.lease', fn ($lease) => $lease->where('status', $filters['lease_status'])))
            ->latest()
            ->get();

        $rows = [['Receipt/Reference','Tenant','Property','Method','Status','Amount PHP','Paid At']];
        foreach ($payments as $payment) {
            $allocation = $payment->allocations->first();
            $lease = $allocation?->invoice?->lease;
            $rows[] = [
                $this->csvSafe($payment->provider_reference ?: 'Payment-'.$payment->id),
                $this->csvSafe($lease?->tenant?->name ?: ''),
                $this->csvSafe($lease?->unit?->property?->name ?: ''),
                $this->csvSafe($payment->method),
                $this->csvSafe($payment->status),
                number_format($payment->amount_centavos / 100, 2, '.', ''),
                $payment->paid_at?->format('Y-m-d H:i:s') ?: '',
            ];
        }
        $filename = 'rentspace-payments-'.$request->user()->id.'.csv';
        $stream = fopen('php://temp', 'r+');
        foreach ($rows as $row) fputcsv($stream, $row);
        rewind($stream);
        return response()->streamDownload(function () use ($stream) {
            fpassthru($stream);
            fclose($stream);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csvSafe(string $value): string
    {
        $value = str_replace(["\r", "\n"], ' ', $value);
        if ($value !== '' && str_starts_with(ltrim($value), '=') === false
            && str_starts_with(ltrim($value), '+') === false
            && str_starts_with(ltrim($value), '-') === false
            && str_starts_with(ltrim($value), '@') === false
            && str_starts_with(ltrim($value), "\t") === false) {
            return $value;
        }
        return "'".$value;
    }
}
