<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TahunAjarController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth', 'verified'])->group(function(){
    Route::resource('/dashboard', DashboardController::class);
    Route::resource('/tahunAjar', TahunAjarController::class);
    Route::resource('/jurusan', JurusanController::class);
    Route::resource('/kelas', KelasController::class);
    Route::resource('/siswa', SiswaController::class);
    Route::put('/siswa/{siswa}/kelasUpdate', [SiswaController::class, 'kelasUpdate'])->name('siswa.kelasUpdate');
    Route::resource('/user', UserManagementController::class);
});

require __DIR__.'/auth.php';
