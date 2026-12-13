<?php // cek lagi

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/armada');
});

// login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// harus login dulu
Route::middleware('auth')->group(function () {

    // khusus admin: tambah, edit, hapus
    Route::middleware('role:admin')->group(function () {
        Route::resource('armada', ArmadaController::class)->except(['index', 'show']);
    });

    // semua yang sudah login: lihat daftar
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');
});
// Endpoint API untuk praktikum deployment
Route::get('/api/armada', function () {
    return \App\Models\Armada::all();
});