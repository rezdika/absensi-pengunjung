<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ReportController;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('visitors', VisitorController::class);
Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/input-absen', [VisitorController::class, 'create'])->name('input-absen');
