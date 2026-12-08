<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicListingController;
use App\Http\Controllers\Landlord\CashPaymentController;
use App\Http\Controllers\Landlord\PropertyController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Webhooks\PayMongoWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicListingController::class, 'index'])->name('home');
Route::get('/apartments/{listing}', [PublicListingController::class, 'show'])->name('listings.show');
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/landlords/register', [AuthController::class, 'landlordForm'])->name('landlords.register');
Route::post('/landlords/register', [AuthController::class, 'landlordStore']);
Route::middleware(['auth', 'workspace'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::middleware('role:ADMIN')->prefix('landlord')->name('landlord.')->group(function () {
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties');
        Route::post('/properties', [PropertyController::class, 'store']);
        Route::post('/properties/{property}/units', [PropertyController::class, 'unit']);
        Route::post('/units/{unit}/publish', [PropertyController::class, 'publish']);
        Route::post('/payments/{payment}/confirm', [CashPaymentController::class, 'confirm'])->name('payments.confirm');
    });
    Route::middleware('role:TENANT')->post('/invoices/{invoice}/cash', [PaymentController::class, 'cash'])->name('tenant.invoices.cash');
});
Route::post('/webhooks/paymongo', PayMongoWebhookController::class)->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])->name('webhooks.paymongo');
