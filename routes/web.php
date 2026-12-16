<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
Route::get('/debtor', [DebtorController::class, 'index'])->name('debtors.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtors.show');
Route::get('/reports/overdue', [ReportsController::class, 'overdue'])->name('reports.overdue');
Route::get('/reports/daily-collection', [ReportsController::class, 'dailyCollection'])->name('reports.daily-collection');
