<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// Web Routes for Solex PrintGuard
Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/dashboard', [DashboardController::class, 'index']);

// Printer Management Routes
Route::get('/admin/printers', [DashboardController::class, 'printers'])->name('admin.printers');
Route::post('/admin/printers', [DashboardController::class, 'storePrinter'])->name('admin.printers.store');
Route::match(['post', 'put'], '/admin/printers/{id}', [DashboardController::class, 'updatePrinter'])->name('admin.printers.update');

// Workstations Fleet Routes
Route::get('/admin/computers', [DashboardController::class, 'computers'])->name('admin.computers');

// Cost Reports & Budgets
Route::get('/admin/reports', [DashboardController::class, 'reports'])->name('admin.reports');
Route::match(['get', 'post'], '/admin/export/csv', [DashboardController::class, 'exportCsv'])->name('admin.export.csv');

// Print Job Simulator (Web Testing Tool)
Route::post('/admin/simulate', [DashboardController::class, 'simulate'])->name('admin.simulate');
