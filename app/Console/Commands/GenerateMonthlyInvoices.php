<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'rentspace:generate-invoices {--period= : YYYY-MM billing period}';
    protected $description = 'Generate idempotent monthly rent invoices for active leases.';
    public function handle(BillingService $billing): int
    {
        $period = Carbon::parse($this->option('period') ?: now('Asia/Manila')->format('Y-m') . '-01', 'Asia/Manila');
        $this->info($billing->generateMonthlyInvoices($period) . ' invoices generated.');
        return self::SUCCESS;
    }
}
