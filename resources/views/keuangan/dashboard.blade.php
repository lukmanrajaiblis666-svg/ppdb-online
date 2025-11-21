@extends('layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">💰 Dashboard Keuangan</h2>
            <p class="mb-0">Kelola pembayaran dan keuangan PPDB dengan mudah</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Pending Verifikasi</h6>
                        <h3 class="fw-bold text-warning">{{ $stats['pending_verifikasi'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-warning rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">⏳</span>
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
                        <h6 class="card-title text-muted mb-2">Total Pemasukan</h6>
                        <h6 class="fw-bold text-success">Rp {{ number_format($stats['total_pemasukan'], 0, ',', '.') }}</h6>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-success rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">💵</span>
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
                        <h6 class="card-title text-muted mb-2">Verified Hari Ini</h6>
                        <h3 class="fw-bold text-info">{{ $stats['verified_today'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-info rounded-circle p-3 d-inline-flex">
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
                        <h6 class="card-title text-muted mb-2">Total Tagihan</h6>
                        <h6 class="fw-bold text-primary">Rp {{ number_format($stats['total_tagihan'], 0, ',', '.') }}</h6>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-primary rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">📊</span>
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
                <h5 class="card-title mb-0">🔧 Menu Keuangan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 3rem;">💰</span>
                                </div>
                                <h6>Verifikasi Pembayaran</h6>
                                <p class="text-muted small">Validasi bukti bayar dan set status</p>
                                <a href="{{ route('keuangan.verifikasi-pembayaran') }}" class="btn btn-warning">
                                    ✅ Verifikasi
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 3rem;">📊</span>
                                </div>
                                <h6>Rekap Keuangan</h6>
                                <p class="text-muted small">Laporan pemasukan per gelombang/jurusan</p>
                                <a href="{{ route('keuangan.rekap-keuangan') }}" class="btn btn-info">
                                    📈 Lihat Rekap
                                </a>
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
                <h5 class="card-title mb-0">ℹ️ Tugas Keuangan</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2">✅ Verifikasi bukti pembayaran</li>
                    <li class="mb-2">💰 Validasi jumlah pembayaran</li>
                    <li class="mb-2">📊 Membuat rekap keuangan</li>
                    <li class="mb-2">📈 Export laporan Excel/PDF</li>
                    <li class="mb-2">🔍 Monitor status pembayaran</li>
                </ul>
            </div>
        </div>
        
        <div class="card card-custom mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">📞 Bantuan</h5>
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    Jika ada masalah dengan pembayaran atau butuh bantuan, hubungi admin sistem.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection