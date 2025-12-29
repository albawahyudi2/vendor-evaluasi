<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;

Route::get('/laporan-eloquent', [LaporanController::class, 'index']);

Route::get('/', [DashboardController::class, 'index']);

Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/create', [ProjectController::class, 'create']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::get('/projects/{id}/edit', [ProjectController::class, 'edit']);
Route::put('/projects/{id}', [ProjectController::class, 'update']);
Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

Route::get('/vendors', [VendorController::class, 'index']);
Route::get('/vendors/create', [VendorController::class, 'create']);
Route::post('/vendors', [VendorController::class, 'store']);

Route::get('/vendors/{id}/edit', [VendorController::class, 'edit']);
Route::put('/vendors/{id}', [VendorController::class, 'update']);
Route::delete('/vendors/{id}', [VendorController::class, 'destroy']);

Route::get('/vendor-aktif/{nilai}', [ReportController::class, 'vendorAktif']);
Route::get('/vendor-terbanyak/{tahun}', [ReportController::class, 'vendorTerbanyak']);
Route::get('/vendor-filter', [ReportController::class, 'vendorAktifProyekSelesai']);

    return view('welcome');

