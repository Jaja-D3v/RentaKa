<?php

namespace App\Console\Commands;

use App\Services\RentalLifecycleService;
use Illuminate\Console\Command;

class ReconcileRentalLifecycle extends Command
{
    protected $signature = 'rentspace:reconcile-rental-lifecycle';
    protected $description = 'Activate/expire eligible leases and synchronize unit occupancy.';
    public function handle(RentalLifecycleService $service): int
    {
        $this->info($service->reconcile() . ' rental lifecycle records synchronized.');
        return self::SUCCESS;
    }
}
