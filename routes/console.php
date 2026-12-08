<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('rentspace:generate-invoices')->monthlyOn(1, '01:05')->timezone('Asia/Manila')->withoutOverlapping();
