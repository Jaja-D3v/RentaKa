<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('rentspace:generate-invoices')->monthlyOn(1, '01:05')->timezone('Asia/Manila')->withoutOverlapping();
Schedule::command('rentspace:reconcile-rental-lifecycle')->dailyAt('00:10')->timezone('Asia/Manila')->withoutOverlapping();
Schedule::command('rentspace:mark-overdue-invoices')->dailyAt('00:15')->timezone('Asia/Manila')->withoutOverlapping();
Schedule::command('nearby-places:import')->weeklyOn(1, '02:30')->timezone('Asia/Manila')->withoutOverlapping();
