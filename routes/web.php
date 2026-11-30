<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\SalesReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Administrative modules for the ecommerce application.
|
*/

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');

Route::get('/sales-reports', [SalesReportController::class, 'index'])->name('sales-reports.index');
