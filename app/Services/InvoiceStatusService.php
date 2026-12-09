<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Carbon;

class InvoiceStatusService
{
    /** Marks outstanding due invoices overdue without touching paid or reversed history. */
    public function markOverdue(?Carbon $date = null): int
    {
        $today = ($date ?: now('Asia/Manila'))->copy()->timezone('Asia/Manila')->toDateString();
        return Invoice::whereIn('status', ['unpaid', 'partially_paid'])->where('balance_centavos', '>', 0)->whereDate('due_date', '<', $today)->update(['status' => 'overdue']);
    }
}
