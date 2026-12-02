<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\MasterMaintenanceController;
use App\Http\Controllers\RiwayatMaintenanceController;
use App\Http\Controllers\RiwayatJamKerjaController;
use App\Http\Controllers\SdpMonitoringController;
use App\Http\Controllers\HistoriGangguanController;
use App\Http\Controllers\GrafikSdpController;

// Redirect halaman utama ke Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 1. Dashboard Utama
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/maintenance/complete/{id}', [DashboardController::class, 'completeMaintenance'])->name('maintenance.complete');

// 2. CRUD Route List Mesin
Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');
Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
Route::put('/mesin/{id}', [MesinController::class, 'update'])->name('mesin.update');
Route::delete('/mesin/{id}', [MesinController::class, 'destroy'])->name('mesin.destroy');

// 3. CRUD Route Master / Jadwal Maintenance
Route::get('/jadwal-maintenance', [MasterMaintenanceController::class, 'index'])->name('jadwal-maintenance.index');
Route::post('/jadwal-maintenance', [MasterMaintenanceController::class, 'store'])->name('jadwal-maintenance.store');
Route::put('/jadwal-maintenance/{id}', [MasterMaintenanceController::class, 'update'])->name('jadwal-maintenance.update');
Route::delete('/jadwal-maintenance/{id}', [MasterMaintenanceController::class, 'destroy'])->name('jadwal-maintenance.destroy');

// 4. Route Riwayat Maintenance
Route::get('/riwayat-maintenance', [RiwayatMaintenanceController::class, 'index'])->name('riwayat-maintenance.index');
Route::post('/riwayat-maintenance/complete/{id}', [RiwayatMaintenanceController::class, 'complete'])->name('riwayat-maintenance.complete');
Route::delete('/riwayat-maintenance/{id}', [RiwayatMaintenanceController::class, 'destroy'])->name('riwayat-maintenance.destroy'); // <--- Route destroy riwayat disisipkan di sini

Route::get('/riwayat-jam-kerja', [RiwayatJamKerjaController::class, 'index'])->name('riwayat-jam-kerja.index');

Route::get('/monitoring-sdp', [SdpMonitoringController::class, 'index'])->name('sdp.index');

Route::get('/sdp/histori-gangguan', [HistoriGangguanController::class, 'index'])->name('histori.gangguan');

Route::get('/grafik-sdp', [GrafikSdpController::class, 'index'])->name('grafik.sdp');