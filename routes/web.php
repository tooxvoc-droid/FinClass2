<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BendaharaController;
use Illuminate\Support\Facades\Route;

// Guest
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/stats', [AdminController::class, 'dashboardStats'])->name('dashboard.stats');
    
    Route::get('/kelas', [AdminController::class, 'kelasIndex'])->name('kelas.index');
    Route::get('/kelas/create', [AdminController::class, 'kelasCreate'])->name('kelas.create');
    Route::post('/kelas', [AdminController::class, 'kelasStore'])->name('kelas.store');
    Route::get('/kelas/{kelas}/edit', [AdminController::class, 'kelasEdit'])->name('kelas.edit');
    Route::put('/kelas/{kelas}', [AdminController::class, 'kelasUpdate'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [AdminController::class, 'kelasDestroy'])->name('kelas.destroy');
    Route::get('/kelas/{kelas}/json', [AdminController::class, 'kelasDetailJson'])->name('kelas.json');
    
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'usersCreate'])->name('users.create');
    Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'usersEdit'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'usersUpdate'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'usersDestroy'])->name('users.destroy');
    
    Route::get('/export/all', [AdminController::class, 'exportAll'])->name('export.all');
});

// Bendahara
Route::middleware(['auth', 'role:bendahara'])->prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('/dashboard', [BendaharaController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/stats', [BendaharaController::class, 'dashboardStats'])->name('dashboard.stats');
    
    Route::get('/siswa', [BendaharaController::class, 'siswaIndex'])->name('siswa.index');
    Route::get('/siswa/create', [BendaharaController::class, 'siswaCreate'])->name('siswa.create');
    Route::post('/siswa', [BendaharaController::class, 'siswaStore'])->name('siswa.store');
    Route::get('/siswa/{student}/edit', [BendaharaController::class, 'siswaEdit'])->name('siswa.edit');
    Route::put('/siswa/{student}', [BendaharaController::class, 'siswaUpdate'])->name('siswa.update');
    Route::delete('/siswa/{student}', [BendaharaController::class, 'siswaDestroy'])->name('siswa.destroy');
    
    Route::get('/kas/matriks', [BendaharaController::class, 'matriksIndex'])->name('kas.matriks');
    Route::post('/kas/matriks/toggle', [BendaharaController::class, 'matriksToggle'])->name('kas.toggle');
    Route::get('/kas/keluar', [BendaharaController::class, 'keluarIndex'])->name('keluar.index');
    Route::post('/kas/keluar', [BendaharaController::class, 'keluarStore'])->name('keluar.store');
    Route::delete('/kas/keluar/{transaction}', [BendaharaController::class, 'keluarDestroy'])->name('keluar.destroy');
    
    Route::get('/export/class', [BendaharaController::class, 'exportClass'])->name('export.class');
});