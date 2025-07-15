<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataIndukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AccessRequestController;
use App\Http\Controllers\DemografiController;
use App\Http\Controllers\DisabilitasController;
use App\Http\Controllers\BansosController;
use App\Http\Controllers\JamsostkController; 




Route::get('/', function () {
    return to_route('login');
});

Route::middleware('auth')->group(function () {
    // Dashboard, bisa diakses semua role kecuali yang dibatasi
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('can:view dashboard')
        ->name('dashboard');

    // Halaman data detail
    Route::get('/data-induk', [DataIndukController::class, 'index'])->name('data.index');
    Route::get('/data-induk/ajax', [DataIndukController::class, 'ajax'])->name('data.ajax');

    // Rute lain untuk profil, dll.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Grup untuk request akses
    // Route::post('/request-access', [AccessRequestController::class, 'store'])->name('access.request');
    // Route::get('/admin/requests', [AccessRequestController::class, 'index'])->name('admin.requests.index');

    // Rute untuk pengguna Mikro mengajukan permintaan
    Route::post('/access-requests', [AccessRequestController::class, 'store'])
        ->middleware('can:request unmasked data')
        ->name('access.request.store');

    // Grup rute untuk administrasi yang hanya bisa diakses oleh operator ke atas
    Route::prefix('admin')->name('admin.')->middleware(['role:Operator Pusdatik|Pimpinan Operator Pusdatik|Superadmin'])->group(function () {
        
        // Rute untuk halaman daftar permintaan
        Route::get('/access-requests', [AccessRequestController::class, 'index'])->name('requests.index');
        
        // Rute untuk menyetujui permintaan
        Route::post('/access-requests/{accessRequest}/approve', [AccessRequestController::class, 'approve'])->name('requests.approve');
        
        // Rute untuk menolak permintaan
        Route::post('/access-requests/{accessRequest}/reject', [AccessRequestController::class, 'reject'])->name('requests.reject');

        Route::resource('users', UserManagementController::class)
            ->only(['index', 'edit', 'update'])
            ->middleware(['role:Pimpinan Operator Pusdatik|Superadmin']);
        Route::resource('users', UserManagementController::class)
            ->middleware(['role:Pimpinan Operator Pusdatik|Superadmin']);
    });

    Route::get('/data-induk/get-kabupaten', [DataIndukController::class, 'getKabupaten'])->name('get.kabupaten');
    Route::post('/data-induk/request-access', [DataIndukController::class, 'requestAccessByFilter'])->name('access.request.by-filter');
    
    Route::get('/demografi', [DemografiController::class, 'index'])->name('demografi.index');
    Route::get('/disabilitas', [DisabilitasController::class, 'index'])->name('disabilitas.index');
    Route::get('/akses-bansos', [BansosController::class, 'index'])->name('bansos.index');
    Route::get('/akses-jamsos-tk', [JamsostkController::class, 'index'])->name('jamsostk.index');
});

require __DIR__.'/auth.php';