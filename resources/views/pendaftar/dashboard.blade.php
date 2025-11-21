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
<!-- Alert Pembayaran -->
@if($stats['payment_status'] !== 'VERIFIED')
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <span style="font-size: 2rem;">💰</span>
                </div>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">⚠️ Pembayaran Diperlukan</h5>
                    <p class="mb-2">Untuk melanjutkan proses pendaftaran, Anda harus melakukan pembayaran terlebih dahulu.</p>
                    <p class="mb-0"><strong>Opsi:</strong> DP (min. Rp 100.000), Cicilan, atau Bayar Lunas</p>
                </div>
                <div>
                    <a href="{{ route('pendaftar.pembayaran') }}" class="btn btn-warning btn-lg">
                        💳 Bayar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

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
                    <!-- Pembayaran - Prioritas Utama -->
                    <div class="col-md-4 mb-3">
                        <div class="card border {{ $stats['payment_status'] !== 'VERIFIED' ? 'border-warning' : 'border-success' }}">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">💰</span>
                                </div>
                                <h6>Pembayaran 
                                    @if($stats['payment_status'] !== 'VERIFIED')
                                        <span class="badge bg-warning text-dark">WAJIB</span>
                                    @endif
                                </h6>
                                <p class="text-muted small">
                                    @if($stats['payment_status'] === 'VERIFIED')
                                        <span class="text-success">✅ Terverifikasi</span>
                                    @elseif($stats['payment_status'] === 'PENDING')
                                        <span class="text-warning">⏳ Menunggu Konfirmasi</span>
                                    @else
                                        <span class="text-danger">⚠️ Belum bayar</span>
                                    @endif
                                </p>
                                <a href="{{ route('pendaftar.pembayaran') }}" 
                                   class="btn {{ $stats['payment_status'] !== 'VERIFIED' ? 'btn-warning' : 'btn-outline-success' }} btn-sm">
                                    {{ $stats['payment_status'] !== 'VERIFIED' ? 'Bayar Sekarang' : 'Lihat Riwayat' }}
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Unggah Dokumen -->
                    <div class="col-md-4 mb-3">
                        <div class="card border {{ $stats['payment_status'] === 'VERIFIED' ? '' : 'opacity-50' }}">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">📄</span>
                                </div>
                                <h6>Unggah Dokumen</h6>
                                <p class="text-muted small">
                                    @if($stats['payment_status'] === 'VERIFIED')
                                        Upload berkas yang diperlukan
                                    @else
                                        <span class="text-muted">Bayar dulu untuk akses</span>
                                    @endif
                                </p>
                                @if($stats['payment_status'] === 'VERIFIED')
                                    <a href="{{ route('pendaftar.status') }}" class="btn btn-outline-primary btn-sm">Akses</a>
                                @else
                                    <button class="btn btn-outline-secondary btn-sm" disabled>Terkunci</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lihat Status -->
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
                
                <!-- Menu Cetak -->
                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">🎫</span>
                                </div>
                                <h6>Cetak Kartu Pendaftaran</h6>
                                <p class="text-muted small">Download kartu pendaftaran PDF</p>
                                <a href="{{ route('pendaftar.cetak-kartu') }}" class="btn btn-outline-primary btn-sm">📄 Download PDF</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card border {{ $stats['payment_status'] === 'VERIFIED' ? '' : 'opacity-50' }}">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <span style="font-size: 2.5rem;">🧾</span>
                                </div>
                                <h6>Cetak Bukti Bayar</h6>
                                <p class="text-muted small">
                                    @if($stats['payment_status'] === 'VERIFIED')
                                        Download bukti pembayaran
                                    @else
                                        Bayar & verifikasi dulu
                                    @endif
                                </p>
                                @if($stats['payment_status'] === 'VERIFIED')
                                    <a href="{{ route('pendaftar.cetak-bukti-bayar') }}" class="btn btn-outline-success btn-sm">📄 Download PDF</a>
                                @else
                                    <button class="btn btn-outline-secondary btn-sm" disabled>Terkunci</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tabel Data Pendaftaran -->
        <div class="card card-custom mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Data Pendaftaran Anda</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <td class="fw-bold" width="30%">No. Pendaftaran</td>
                            <td>{{ $stats['no_pendaftaran'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Nama Lengkap</td>
                            <td>{{ $pendaftar->dataSiswa->nama ?? auth()->user()->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">NIK</td>
                            <td>{{ $pendaftar->dataSiswa->nik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">NISN</td>
                            <td>{{ $pendaftar->dataSiswa->nisn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jurusan Pilihan</td>
                            <td>{{ $pendaftar->jurusan->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Gelombang</td>
                            <td>{{ $pendaftar->gelombang->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status Pendaftaran</td>
                            <td>
                                @if($pendaftar->status == 'SUBMIT')
                                    <span class="badge bg-warning">📝 Disubmit</span>
                                @elseif($pendaftar->status == 'ADM_PASS')
                                    <span class="badge bg-success">✅ Lulus Administrasi</span>
                                @elseif($pendaftar->status == 'ADM_REJECT')
                                    <span class="badge bg-danger">❌ Ditolak Administrasi</span>
                                @elseif($pendaftar->status == 'PAID')
                                    <span class="badge bg-info">💰 Sudah Bayar</span>
                                @else
                                    <span class="badge bg-secondary">{{ $pendaftar->status }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status Pembayaran</td>
                            <td>
                                @if($stats['payment_status'] === 'VERIFIED')
                                    <span class="badge bg-success">✅ Terverifikasi</span>
                                @elseif($stats['payment_status'] === 'PENDING')
                                    <span class="badge bg-warning">⏳ Menunggu Verifikasi</span>
                                @else
                                    <span class="badge bg-danger">❌ Belum Bayar</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Tanggal Daftar</td>
                            <td>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @if($pembayaran)
                        <tr>
                            <td class="fw-bold">Jumlah Bayar</td>
                            <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                        </tr>
                        @if($pembayaran->sisa_bayar > 0)
                        <tr>
                            <td class="fw-bold">Sisa Bayar</td>
                            <td class="text-danger">Rp {{ number_format($pembayaran->sisa_bayar, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        @endif
                    </table>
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
                <p class="text-muted mb-4">Anda belum melakukan pendaftaran. Silakan lengkapi form pendaftaran dan lakukan pembayaran untuk memulai proses PPDB.</p>
                
                <div class="alert alert-info mb-4">
                    <h6 class="alert-heading">💰 Informasi Pembayaran</h6>
                    <p class="mb-0">Setelah mendaftar, Anda <strong>wajib melakukan pembayaran</strong> untuk melanjutkan proses. Tersedia opsi DP, cicilan, atau bayar lunas.</p>
                </div>
                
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