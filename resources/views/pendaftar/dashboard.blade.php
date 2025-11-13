@extends('layouts.app')

@section('title', 'Dashboard Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">🎓 Dashboard Calon Siswa</h2>
            <p class="mb-0">Selamat datang di sistem PPDB Online {{ date('Y') }}</p>
        </div>
    </div>
</div>

@if($stats['is_registered'])
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">No. Pendaftaran</h6>
                        <h5 class="fw-bold text-primary">{{ $stats['no_pendaftaran'] }}</h5>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-primary rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">🎫</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Status</h6>
                        <h6 class="fw-bold text-success">{{ $pendaftar->getStatusTextAttribute() }}</h6>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-success rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">✅</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Berkas Upload</h6>
                        <h3 class="fw-bold text-info">{{ $stats['berkas_count'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-info rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">📄</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Tanggal Daftar</h6>
                        <h6 class="fw-bold text-warning">{{ $pendaftar->created_at->format('d/m/Y') }}</h6>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-warning rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">📅</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📝 Menu Utama</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card border">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">📄</span>
                                </div>
                                <h6>Unggah Dokumen</h6>
                                <p class="text-muted small">Upload berkas yang diperlukan</p>
                                <a href="{{ route('pendaftar.status') }}" class="btn btn-outline-primary btn-sm">Akses</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">💰</span>
                                </div>
                                <h6>Pembayaran</h6>
                                <p class="text-muted small">
                                    @if($stats['payment_status'] === 'VERIFIED')
                                        <span class="text-success">✅ Terverifikasi</span>
                                    @elseif($stats['payment_status'] === 'PENDING')
                                        <span class="text-warning">⏳ Menunggu Verifikasi</span>
                                    @else
                                        <span class="text-muted">Belum bayar</span>
                                    @endif
                                </p>
                                <a href="{{ route('pendaftar.pembayaran') }}" class="btn btn-outline-success btn-sm">Akses</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">📊</span>
                                </div>
                                <h6>Lihat Status</h6>
                                <p class="text-muted small">Pantau progress pendaftaran</p>
                                <a href="{{ route('pendaftar.status') }}" class="btn btn-outline-info btn-sm">Akses</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">❓ Bantuan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>📞 Kontak</h6>
                    <p class="small text-muted">Telp: (021) 123-4567<br>Email: info@ppdb.sch.id</p>
                </div>
                <div class="mb-3">
                    <h6>🕰 Jam Operasional</h6>
                    <p class="small text-muted">Senin - Jumat: 08:00 - 16:00<br>Sabtu: 08:00 - 12:00</p>
                </div>
                <button class="btn btn-outline-info btn-sm w-100">❓ FAQ</button>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <span style="font-size: 5rem;">📝</span>
                </div>
                <h3>Selamat Datang di PPDB Online!</h3>
                <p class="text-muted mb-4">Anda belum melakukan pendaftaran. Silakan lengkapi form pendaftaran terlebih dahulu untuk memulai proses PPDB.</p>
                
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <span style="font-size: 3rem;">📝</span>
                                        </div>
                                        <h6>Form Pendaftaran</h6>
                                        <p class="text-muted small">Lengkapi data pendaftaran Anda</p>
                                        <a href="{{ route('pendaftar.form') }}" class="btn btn-primary-custom">Mulai Daftar</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <span style="font-size: 3rem;">❓</span>
                                        </div>
                                        <h6>Bantuan</h6>
                                        <p class="text-muted small">Pusat bantuan dan FAQ</p>
                                        <button class="btn btn-outline-info">Lihat FAQ</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection