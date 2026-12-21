<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BillingService
{
    /** Creates one rent invoice per active lease and month; the database unique key makes retries safe. */
    public function generateMonthlyInvoices(Carbon $period): int
    {
        $created = 0;
        Lease::where('status', 'active')->whereDate('start_date', '<=', $period->endOfMonth())->whereDate('end_date', '>=', $period->startOfMonth())->each(function (Lease $lease) use ($period, &$created) {
            $billingPeriod = $period->copy()->startOfMonth()->toDateString();
            $invoice = DB::transaction(function () use ($lease, $billingPeriod, $period) {
                if (Invoice::where('lease_id', $lease->id)->where('invoice_type', 'rent')->whereDate('billing_period', $billingPeriod)->exists()) return null;
                $due = $period->copy()->day(min($lease->due_day, $period->daysInMonth));
                $invoice = Invoice::create(['landlord_id' => $lease->landlord_id, 'lease_id' => $lease->id, 'invoice_type' => 'rent', 'invoice_number' => 'RS-' . $period->format('Ym') . '-' . str_pad((string)$lease->id, 6, '0', STR_PAD_LEFT), 'billing_period' => $billingPeriod, 'issue_date' => now('UTC')->toDateString(), 'due_date' => $due->toDateString(), 'total_centavos' => $lease->monthly_rent_centavos, 'balance_centavos' => $lease->monthly_rent_centavos, 'status' => 'unpaid']);
                DB::table('invoice_items')->insert(['invoice_id' => $invoice->id, 'category' => 'monthly_rent', 'description' => 'Monthly rent for ' . $period->format('F Y'), 'amount_centavos' => $lease->monthly_rent_centavos, 'created_at' => now(), 'updated_at' => now()]);
                return $invoice;
            });
            if ($invoice) $created++;
        });
        return $created;
    }
}
