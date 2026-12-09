<?php

namespace App\Console\Commands;

use App\Services\InvoiceStatusService;
use Illuminate\Console\Command;

class MarkOverdueInvoices extends Command
{
    protected $signature = 'rentspace:mark-overdue-invoices';
    protected $description = 'Mark outstanding invoices overdue using Asia/Manila date boundaries.';
    public function handle(InvoiceStatusService $service): int
    {
        $this->info($service->markOverdue() . ' invoices marked overdue.');
        return self::SUCCESS;
    }
}
