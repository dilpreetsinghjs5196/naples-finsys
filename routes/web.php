<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ImportController;

Route::get('/', function () {
    return redirect('/reports/dashboard');
});

Route::prefix('reports')->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/cash', [ReportController::class, 'cash'])->name('reports.cash');
    Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.pl');
    Route::get('/profit-loss/monthly', [ReportController::class, 'monthlyPL'])->name('reports.pl.monthly');
    Route::get('/profit-loss/quarterly', [ReportController::class, 'quarterlyPL'])->name('reports.pl.quarterly');
    Route::get('/expenses/pie', [ReportController::class, 'expensePie'])->name('reports.expenses.pie');
    Route::get('/ap-aging', [ReportController::class, 'apAging'])->name('reports.ap-aging');
    Route::get('/export/{type}', [ReportController::class, 'export'])->name('reports.export');
});

Route::get('/import', [ImportController::class, 'showForm'])->name('import.form');
Route::post('/import', [ImportController::class, 'import'])->name('import');
Route::post('/import/truncate', [ImportController::class, 'truncate'])->name('import.truncate');
