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
Route::post('/send-otp', [RegisterController::class, 'sendOtp'])->name('send-otp');
Route::post('/verify-otp', [RegisterController::class, 'verifyOtp'])->name('verify-otp');

// Auth routes
Auth::routes();

// Dashboard redirect based on role
Route::get('/home', function () {
    $user = Auth::user();
    if (!$user) return redirect()->route('login');

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'keuangan':
            return redirect()->route('keuangan.dashboard');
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

// Test route untuk debug
Route::get('/test-keuangan', function () {
    if (!auth()->check()) return 'Not logged in';
    $user = auth()->user();
    return [
        'email' => $user->email,
        'role' => $user->role,
        'aktif' => $user->aktif,
        'can_access' => $user->role === 'keuangan' && $user->aktif
    ];
})->middleware('auth');

// Include test routes
include __DIR__ . '/test.php';
include __DIR__ . '/debug.php';
include __DIR__ . '/test-email.php';

// Pendaftar routes
Route::middleware(['auth', 'role:pendaftar'])->group(function () {
    Route::get('/pendaftar/dashboard', [PendaftarController::class, 'dashboard'])->name('pendaftar.dashboard');
    Route::get('/pendaftar/form', [PendaftarController::class, 'showFormPendaftaran'])->name('pendaftar.form');
    Route::post('/pendaftar/submit', [PendaftarController::class, 'submitPendaftaran'])->name('pendaftar.submit');
    Route::post('/pendaftar/upload-berkas', [PendaftarController::class, 'uploadBerkas'])->name('pendaftar.upload-berkas');
    Route::get('/pendaftar/status', [PendaftarController::class, 'statusPendaftaran'])->name('pendaftar.status');
    Route::get('/pendaftar/lihat-status', [PendaftarController::class, 'statusPendaftaran'])->name('pendaftar.lihat-status');
    Route::get('/pendaftar/pembayaran', [PendaftarController::class, 'showPembayaran'])->name('pendaftar.pembayaran');
    Route::post('/pendaftar/bayar', [PendaftarController::class, 'submitPembayaran'])->name('pendaftar.bayar');
    Route::get('/pendaftar/cetak-kartu', [PendaftarController::class, 'cetakKartu'])->name('pendaftar.cetak-kartu');
    Route::get('/pendaftar/cetak-bukti-bayar', [PendaftarController::class, 'cetakBuktiBayar'])->name('pendaftar.cetak-bukti-bayar');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/data-pendaftar', [AdminController::class, 'dataPendaftar'])->name('admin.data-pendaftar');
    Route::get('/admin/detail-pendaftar/{pendaftar}', [AdminController::class, 'detailPendaftar'])->name('admin.detail-pendaftar');
    Route::post('/admin/verifikasi-adm/{pendaftar}', [AdminController::class, 'verifikasiAdministrasi'])->name('admin.verifikasi-adm');

    Route::get('/admin/master-data', [AdminController::class, 'masterData'])->name('admin.master-data');
    Route::get('/admin/master-jurusan', [AdminController::class, 'masterJurusan'])->name('admin.master-jurusan');
    Route::post('/admin/store-jurusan', [AdminController::class, 'storeJurusan'])->name('admin.store-jurusan');
    Route::put('/admin/update-jurusan/{jurusan}', [AdminController::class, 'updateJurusan'])->name('admin.update-jurusan');
    Route::delete('/admin/delete-jurusan/{jurusan}', [AdminController::class, 'deleteJurusan'])->name('admin.delete-jurusan');

    Route::get('/admin/master-gelombang', [AdminController::class, 'masterGelombang'])->name('admin.master-gelombang');
    Route::post('/admin/store-gelombang', [AdminController::class, 'storeGelombang'])->name('admin.store-gelombang');
    Route::put('/admin/update-gelombang/{gelombang}', [AdminController::class, 'updateGelombang'])->name('admin.update-gelombang');
    Route::delete('/admin/delete-gelombang/{gelombang}', [AdminController::class, 'deleteGelombang'])->name('admin.delete-gelombang');

    Route::get('/admin/monitoring-berkas', [AdminController::class, 'monitoringBerkas'])->name('admin.monitoring-berkas');
    Route::get('/admin/peta-sebaran', [AdminController::class, 'petaSebaran'])->name('admin.peta-sebaran');
    
    Route::get('/admin/verifikasi-pembayaran', [AdminController::class, 'verifikasiPembayaran'])->name('admin.verifikasi-pembayaran');
    Route::post('/admin/update-pembayaran/{pembayaran}', [AdminController::class, 'updatePembayaran'])->name('admin.update-pembayaran');

    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/admin/export-pdf', [AdminController::class, 'exportPdf'])->name('admin.export-pdf');
    Route::get('/admin/export-excel', [AdminController::class, 'exportExcel'])->name('admin.export-excel');
    Route::post('/admin/send-notification/{pendaftar}', [AdminController::class, 'sendNotification'])->name('admin.send-notification');
    
    Route::get('/admin/keputusan-penerimaan', [AdminController::class, 'keputusanPenerimaan'])->name('admin.keputusan-penerimaan');
    Route::post('/admin/keputusan-penerimaan/{pendaftar}', [AdminController::class, 'updateKeputusanPenerimaan'])->name('admin.update-keputusan-penerimaan');
    
    Route::post('/admin/store-user', [AdminController::class, 'storeUser'])->name('admin.store-user');
    Route::put('/admin/update-user/{user}', [AdminController::class, 'updateUser'])->name('admin.update-user');
    Route::delete('/admin/delete-user/{user}', [AdminController::class, 'deleteUser'])->name('admin.delete-user');
});

// Verifikator routes
Route::middleware(['auth', 'role:verifikator_adm'])->group(function () {
    Route::get('/verifikator/dashboard', [VerifikatorController::class, 'dashboard'])->name('verifikator.dashboard');
    Route::get('/verifikator/data-pendaftar', [VerifikatorController::class, 'dataPendaftar'])->name('verifikator.data-pendaftar');
    Route::get('/verifikator/detail/{pendaftar}', [VerifikatorController::class, 'detailPendaftar'])->name('verifikator.detail');
    Route::post('/verifikator/verifikasi/{pendaftar}', [VerifikatorController::class, 'verifikasiPendaftar'])->name('verifikator.verifikasi');
    Route::post('/verifikator/update-berkas/{berkas}', [VerifikatorController::class, 'updateBerkas'])->name('verifikator.update-berkas');
    Route::post('/verifikator/update-berkas-by-id/{id}', [VerifikatorController::class, 'updateBerkasById'])->name('verifikator.update-berkas-by-id');
    Route::delete('/verifikator/delete-berkas/{id}', [VerifikatorController::class, 'deleteBerkas'])->name('verifikator.delete-berkas');
    Route::get('/verifikator/edit-berkas/{id}', [VerifikatorController::class, 'editBerkas'])->name('verifikator.edit-berkas');
    Route::put('/verifikator/update-file-berkas/{id}', [VerifikatorController::class, 'updateFileBerkas'])->name('verifikator.update-file-berkas');
    Route::get('/verifikator/pembayaran', [VerifikatorController::class, 'verifikasiPembayaran'])->name('verifikator.pembayaran');
    Route::post('/verifikator/verifikasi-bayar/{pembayaran}', [VerifikatorController::class, 'verifikasiBayar'])->name('verifikator.verifikasi-bayar');
    Route::get('/verifikator/bukti/{filename}', [VerifikatorController::class, 'showBukti'])->name('verifikator.bukti');
    Route::get('/verifikator/cetak-pendaftar', [VerifikatorController::class, 'cetakDataPendaftar'])->name('verifikator.cetak-pendaftar');
    Route::get('/verifikator/cetak-pembayaran', [VerifikatorController::class, 'cetakPembayaran'])->name('verifikator.cetak-pembayaran');
    Route::get('/verifikator/cetak-kartu/{pendaftar}', [VerifikatorController::class, 'cetakKartu'])->name('verifikator.cetak-kartu');
    Route::get('/berkas/{filename}', [VerifikatorController::class, 'showBerkas'])->name('show.berkas');
});

// Keuangan routes
Route::middleware(['auth', 'role:keuangan'])->group(function () {
    Route::get('/keuangan/dashboard', [\App\Http\Controllers\KeuanganController::class, 'dashboard'])->name('keuangan.dashboard');
    Route::get('/keuangan/verifikasi-pembayaran', [\App\Http\Controllers\KeuanganController::class, 'verifikasiPembayaran'])->name('keuangan.verifikasi-pembayaran');
    Route::post('/keuangan/update-pembayaran/{pembayaran}', [\App\Http\Controllers\KeuanganController::class, 'updatePembayaran'])->name('keuangan.update-pembayaran');
    Route::get('/keuangan/rekap-keuangan', [\App\Http\Controllers\KeuanganController::class, 'rekapKeuangan'])->name('keuangan.rekap-keuangan');
    Route::get('/keuangan/export-rekap', [\App\Http\Controllers\KeuanganController::class, 'exportRekap'])->name('keuangan.export-rekap');
    Route::get('/keuangan/bukti/{filename}', [\App\Http\Controllers\KeuanganController::class, 'showBukti'])->name('keuangan.bukti');
    Route::get('/keuangan/data-pendaftar', [AdminController::class, 'dataPendaftar'])->name('keuangan.data-pendaftar');
});

// Manajemen routes
Route::middleware(['auth', 'role:kepsek,manajemen'])->group(function () {
    Route::get('/manajemen/dashboard', [ManajemenController::class, 'dashboard'])->name('manajemen.dashboard');
    Route::get('/manajemen/print-dashboard', [ManajemenController::class, 'printDashboard'])->name('manajemen.print-dashboard');
    Route::get('/manajemen/data-pendaftar', [ManajemenController::class, 'dataPendaftar'])->name('manajemen.data-pendaftar');
    Route::get('/manajemen/detail-pendaftar/{pendaftar}', [ManajemenController::class, 'detailPendaftar'])->name('manajemen.detail-pendaftar');
    Route::get('/manajemen/analisis-domisili', [ManajemenController::class, 'analisisDomisili'])->name('manajemen.analisis-domisili');
    Route::get('/manajemen/print-domisili', [ManajemenController::class, 'printDomisili'])->name('manajemen.print-domisili');
});
