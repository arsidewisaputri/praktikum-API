<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataFakultasController;
use App\Http\Controllers\DataProdiController;
use App\Http\Controllers\DataMahasiswaController;
use App\Http\Controllers\DataDosenController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===============================
// Redirect halaman utama ke login
// ===============================
Route::redirect('/', '/login');

// ===============================
// AUTH ROUTES (LOGIN & REGISTER)
// ===============================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login/post', [AuthController::class, 'formLogin'])->name('form.login');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register/post', [AuthController::class, 'formRegister'])->name('form.register');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// ===============================
// ROUTES YANG HANYA BISA DIAKSES SETELAH LOGIN
// ===============================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // DATA FAKULTAS
    Route::get('/datafakultas', [DataFakultasController::class, 'index'])->name('datafakultas.index');
    Route::post('/datafakultas', [DataFakultasController::class, 'store'])->name('fakultas.store');
    Route::get('/datafakultas/create', [DataFakultasController::class, 'create'])->name('datafakultas.create');
    Route::get('/datafakultas/{id}', [DataFakultasController::class, 'show'])->name('datafakultas.show');
    Route::get('/datafakultas/{id}/edit', [DataFakultasController::class, 'edit'])->name('datafakultas.edit');
    Route::put('/datafakultas/{id}', [DataFakultasController::class, 'update'])->name('datafakultas.update');
    Route::delete('/datafakultas/{id}', [DataFakultasController::class, 'destroy'])->name('datafakultas.destroy');

    // DATA PRODI
    Route::get('/dataprodi', [DataProdiController::class, 'index'])->name('dataprodi.index');
    Route::post('/dataprodi', [DataProdiController::class, 'store'])->name('prodi.store');
    Route::get('/dataprodi/create2', [DataProdiController::class, 'create'])->name('dataprodi.create');
    Route::get('/dataprodi/{id}', [DataProdiController::class, 'show'])->name('dataprodi.show');
    Route::get('/dataprodi/{id}/edit2', [DataProdiController::class, 'edit'])->name('dataprodi.edit');
    Route::put('/dataprodi/{id}', [DataProdiController::class, 'update'])->name('dataprodi.update');
    Route::delete('/dataprodi/{id}', [DataProdiController::class, 'destroy'])->name('dataprodi.destroy');

    // DATA DOSEN
    Route::get('/datadosen', [DataDosenController::class, 'index'])->name('datadosen.index');
    Route::post('/datadosen/store', [DataDosenController::class, 'store'])->name('dosen.store');
    Route::get('/datadosen/create4', [DataDosenController::class, 'create'])->name('datadosen.create');
    Route::get('/datadosen/{id}', [DataDosenController::class, 'show'])->name('datadosen.show');
    Route::get('/datadosen/{id}/edit4', [DataDosenController::class, 'edit'])->name('datadosen.edit');
    Route::put('/datadosen/{id}', [DataDosenController::class, 'update'])->name('datadosen.update');
    Route::delete('/datadosen/{id}', [DataDosenController::class, 'destroy'])->name('datadosen.destroy');

    // DATA MAHASISWA
    Route::get('/datamahasiswa', [DataMahasiswaController::class, 'index'])->name('datamahasiswa.index');
    Route::post('/datamahasiswa/store', [DataMahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/datamahasiswa/create3', [DataMahasiswaController::class, 'create'])->name('datamahasiswa.create');
    Route::get('/datamahasiswa/{id}/edit', [DataMahasiswaController::class, 'edit'])->name('datamahasiswa.edit');
    Route::put('/datamahasiswa/{id}', [DataMahasiswaController::class, 'update'])->name('datamahasiswa.update');
    Route::delete('/datamahasiswa/{id}', [DataMahasiswaController::class, 'destroy'])->name('datamahasiswa.destroy');
});
