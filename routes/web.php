<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VerifikatorController;
use App\Http\Controllers\ManajemenController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Auth routes
Auth::routes();

// Dashboard redirect based on role
Route::get('/home', function () {
    $user = Auth::user();
    if (!$user) return redirect()->route('login');

    switch ($user->role) {
        case 'admin':
        case 'keuangan':
            return redirect()->route('admin.dashboard');
        case 'verifikator_adm':
            return redirect()->route('verifikator.dashboard');
        case 'kepsek':
        case 'manajemen':
            return redirect()->route('manajemen.dashboard');
        case 'pendaftar':
            return redirect()->route('pendaftar.dashboard');
        default:
            return redirect()->route('admin.dashboard');
    }
})->middleware('auth');

// Logout route
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');

// CSRF refresh route
Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
});

// Pendaftar routes
Route::middleware(['auth'])->group(function () {
    Route::get('/pendaftar/dashboard', [PendaftarController::class, 'dashboard'])->name('pendaftar.dashboard');
    Route::get('/pendaftar/form', [PendaftarController::class, 'showFormPendaftaran'])->name('pendaftar.form');
    Route::post('/pendaftar/submit', [PendaftarController::class, 'submitPendaftaran'])->name('pendaftar.submit');
    Route::post('/pendaftar/upload-berkas', [PendaftarController::class, 'uploadBerkas'])->name('pendaftar.upload-berkas');
    Route::get('/pendaftar/status', [PendaftarController::class, 'statusPendaftaran'])->name('pendaftar.status');
    Route::get('/pendaftar/pembayaran', [PendaftarController::class, 'showPembayaran'])->name('pendaftar.pembayaran');
    Route::post('/pendaftar/bayar', [PendaftarController::class, 'submitPembayaran'])->name('pendaftar.bayar');
});

// Admin routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/data-pendaftar', [AdminController::class, 'dataPendaftar'])->name('admin.data-pendaftar');
    Route::post('/admin/verifikasi-adm/{pendaftar}', [AdminController::class, 'verifikasiAdministrasi'])->name('admin.verifikasi-adm');

    Route::get('/admin/master-jurusan', [AdminController::class, 'masterJurusan'])->name('admin.master-jurusan');
    Route::post('/admin/store-jurusan', [AdminController::class, 'storeJurusan'])->name('admin.store-jurusan');
    Route::put('/admin/update-jurusan/{jurusan}', [AdminController::class, 'updateJurusan'])->name('admin.update-jurusan');
    Route::delete('/admin/delete-jurusan/{jurusan}', [AdminController::class, 'deleteJurusan'])->name('admin.delete-jurusan');

    Route::get('/admin/master-gelombang', [AdminController::class, 'masterGelombang'])->name('admin.master-gelombang');
    Route::post('/admin/store-gelombang', [AdminController::class, 'storeGelombang'])->name('admin.store-gelombang');

    Route::get('/admin/verifikasi-pembayaran', [AdminController::class, 'verifikasiPembayaran'])->name('admin.verifikasi-pembayaran');
    Route::post('/admin/update-pembayaran/{pendaftar}', [AdminController::class, 'updatePembayaran'])->name('admin.update-pembayaran');

    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
});

// Verifikator routes
Route::middleware(['auth'])->group(function () {
    Route::get('/verifikator/dashboard', [VerifikatorController::class, 'dashboard'])->name('verifikator.dashboard');
    Route::get('/verifikator/data-pendaftar', [VerifikatorController::class, 'dataPendaftar'])->name('verifikator.data-pendaftar');
    Route::get('/verifikator/detail/{pendaftar}', [VerifikatorController::class, 'detailPendaftar'])->name('verifikator.detail');
    Route::post('/verifikator/verifikasi/{pendaftar}', [VerifikatorController::class, 'verifikasiPendaftar'])->name('verifikator.verifikasi');
    Route::get('/verifikator/pembayaran', [VerifikatorController::class, 'verifikasiPembayaran'])->name('verifikator.pembayaran');
    Route::post('/verifikator/verifikasi-bayar/{pembayaran}', [VerifikatorController::class, 'verifikasiBayar'])->name('verifikator.verifikasi-bayar');
});

// Manajemen routes
Route::middleware(['auth'])->group(function () {
    Route::get('/manajemen/dashboard', [ManajemenController::class, 'dashboard'])->name('manajemen.dashboard');
});
