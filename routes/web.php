<?php

use App\Http\Controllers\AhpController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WhatIfController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    // 01 Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 02 Data Supplier
    Route::resource('suppliers', SupplierController::class);
    Route::post('/suppliers/{supplier}/materials', [SupplierController::class, 'attachMaterial'])->name('suppliers.materials.attach');
    Route::delete('/suppliers/{supplier}/materials/{supplierMaterial}', [SupplierController::class, 'detachMaterial'])->name('suppliers.materials.detach');

    // 03 Master Data (Jenis Bahan & Kriteria)
    Route::get('/master-data', [MaterialController::class, 'index'])->name('master.index');
    Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
    Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::put('/criteria/{criterion}', [CriteriaController::class, 'update'])->name('criteria.update');

    // 04 Perhitungan AHP
    Route::get('/ahp', [AhpController::class, 'index'])->name('ahp.index');
    Route::post('/ahp/periods', [AhpController::class, 'storePeriod'])->name('ahp.periods.store');
    Route::post('/ahp/periods/{period}/activate', [AhpController::class, 'activatePeriod'])->name('ahp.periods.activate');
    Route::post('/ahp/calculate', [AhpController::class, 'calculate'])->name('ahp.calculate');
    Route::post('/ahp/save', [AhpController::class, 'save'])->name('ahp.save');

    // 05 Pesanan & Perangkingan TOPSIS
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('/orders/{order}/ranking', [RankingController::class, 'show'])->name('orders.ranking');
    Route::post('/orders/{order}/ranking', [RankingController::class, 'calculate'])->name('orders.ranking.calculate');

    // Detail Rekomendasi & Drill-down Supplier
    Route::get('/recommendations/{calculation}', [RecommendationController::class, 'show'])->name('recommendations.show');
    Route::post('/recommendations/{calculation}/save', [RecommendationController::class, 'save'])->name('recommendations.save');
    Route::post('/recommendations/{calculation}/decide', [RecommendationController::class, 'decide'])->name('recommendations.decide');
    Route::get('/recommendations/{calculation}/supplier/{supplier}', [RecommendationController::class, 'supplierDetail'])->name('recommendations.supplier');

    // 06 What-If Analysis
    Route::get('/what-if', [WhatIfController::class, 'index'])->name('whatif.index');
    Route::post('/what-if/simulate', [WhatIfController::class, 'simulate'])->name('whatif.simulate');
    Route::post('/what-if/save', [WhatIfController::class, 'save'])->name('whatif.save');

    // 07 Riwayat & Laporan
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{calculation}', [HistoryController::class, 'show'])->name('history.show');
    Route::get('/reports/{calculation}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    Route::get('/reports/{calculation}/excel', [ReportController::class, 'excel'])->name('reports.excel');
});
