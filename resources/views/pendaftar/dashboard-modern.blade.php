@extends('layouts.modern')

@section('title', 'Dashboard - PPDB Online')

@section('content')
<div class="container-fluid" style="padding-top: 80px;">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar-modern">
            <div class="p-3">
                <h6 class="text-muted mb-3">NAVIGATION</h6>
                <ul class="nav flex-column sidebar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('pendaftar.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pendaftar.form') }}">
                            <i class="fas fa-edit me-2"></i>
                            Form Pendaftaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pendaftar.status') }}">
                            <i class="fas fa-file-upload me-2"></i>
                            Upload Dokumen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pendaftar.pembayaran') }}">
                            <i class="fas fa-credit-card me-2"></i>
                            Pembayaran
                        </a>
                    </li>
                </ul>

                <hr class="my-4" style="border-color: var(--border-color);">

                <h6 class="text-muted mb-3">QUICK ACTIONS</h6>
                <div class="d-grid gap-2">
                    @if($pendaftar && $pendaftar->status == 'LULUS')
                        <a href="{{ route('pendaftar.cetak-kartu') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-download me-1"></i>
                            Cetak Kartu
                        </a>
                    @endif
                    @if($pembayaran && $pembayaran->status == 'VERIFIED')
                        <a href="{{ route('pendaftar.cetak-bukti-bayar') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-receipt me-1"></i>
                            Bukti Bayar
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 main-content">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Dashboard</h2>
                    <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="text-muted me-3">{{ date('l, d F Y') }}</span>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Status Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-label">Status Pendaftaran</div>
                            <div class="stat-number" style="font-size: 1.25rem;">
                                @if($pendaftar)
                                    @switch($pendaftar->status)
                                        @case('DRAFT')
                                            <span class="badge bg-secondary">Draft</span>
                                            @break
                                        @case('SUBMITTED')
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @break
                                        @case('VERIFIED')
                                            <span class="badge bg-info">Terverifikasi</span>
                                            @break
                                        @case('PAID')
                                            <span class="badge bg-success">Sudah Bayar</span>
                                            @break
                                        @case('LULUS')
                                            <span class="badge bg-primary">Lulus</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">Belum Daftar</span>
                                    @endswitch
                                @else
                                    <span class="badge bg-secondary">Belum Daftar</span>
                                @endif
                            </div>
                        </div>
                        <i class="fas fa-clipboard-check fa-2x text-primary"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-label">No. Pendaftaran</div>
                            <div class="stat-number" style="font-size: 1.25rem;">
                                {{ $pendaftar->no_pendaftaran ?? 'Belum Ada' }}
                            </div>
                        </div>
                        <i class="fas fa-id-card fa-2x text-primary"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-label">Jurusan Pilihan</div>
                            <div class="stat-number" style="font-size: 1.25rem;">
                                {{ $pendaftar->jurusan->nama ?? 'Belum Dipilih' }}
                            </div>
                        </div>
                        <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-label">Status Pembayaran</div>
                            <div class="stat-number" style="font-size: 1.25rem;">
                                @if($pembayaran)
                                    @switch($pembayaran->status)
                                        @case('PENDING')
                                            <span class="badge bg-warning">Menunggu</span>
                                            @break
                                        @case('VERIFIED')
                                            <span class="badge bg-success">Terverifikasi</span>
                                            @break
                                        @case('REJECTED')
                                            <span class="badge bg-danger">Ditolak</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">Belum Bayar</span>
                                    @endswitch
                                @else
                                    <span class="badge bg-secondary">Belum Bayar</span>
                                @endif
                            </div>
                        </div>
                        <i class="fas fa-credit-card fa-2x text-primary"></i>
                    </div>
                </div>
            </div>

            <!-- Progress Timeline -->
            <div class="card-modern">
                <h5>Progress Pendaftaran</h5>
                <div class="timeline">
                    <div class="timeline-item {{ $pendaftar ? 'completed' : '' }}">
                        <div class="timeline-marker {{ $pendaftar ? 'bg-success' : 'bg-secondary' }}">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Registrasi Akun</h6>
                            <p class="text-muted">Akun berhasil dibuat</p>
                            <small class="text-muted">{{ auth()->user()->created_at->format('d M Y H:i') }}</small>
                        </div>
                    </div>

                    <div class="timeline-item {{ $pendaftar && $pendaftar->status != 'DRAFT' ? 'completed' : '' }}">
                        <div class="timeline-marker {{ $pendaftar && $pendaftar->status != 'DRAFT' ? 'bg-success' : 'bg-secondary' }}">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Mengisi Form Pendaftaran</h6>
                            <p class="text-muted">Lengkapi data pribadi dan pilih jurusan</p>
                            @if($pendaftar && $pendaftar->status != 'DRAFT')
                                <small class="text-muted">{{ $pendaftar->created_at->format('d M Y H:i') }}</small>
                            @endif
                        </div>
                    </div>

                    <div class="timeline-item {{ $pendaftar && in_array($pendaftar->status, ['VERIFIED', 'PAID', 'LULUS']) ? 'completed' : '' }}">
                        <div class="timeline-marker {{ $pendaftar && in_array($pendaftar->status, ['VERIFIED', 'PAID', 'LULUS']) ? 'bg-success' : 'bg-secondary' }}">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Verifikasi Administrasi</h6>
                            <p class="text-muted">Data dan dokumen diverifikasi oleh admin</p>
                            @if($pendaftar && in_array($pendaftar->status, ['VERIFIED', 'PAID', 'LULUS']))
                                <small class="text-muted">Terverifikasi</small>
                            @endif
                        </div>
                    </div>

                    <div class="timeline-item {{ $pembayaran && $pembayaran->status == 'VERIFIED' ? 'completed' : '' }}">
                        <div class="timeline-marker {{ $pembayaran && $pembayaran->status == 'VERIFIED' ? 'bg-success' : 'bg-secondary' }}">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Pembayaran</h6>
                            <p class="text-muted">Bayar biaya pendaftaran</p>
                            @if($pembayaran && $pembayaran->status == 'VERIFIED')
                                <small class="text-muted">{{ $pembayaran->updated_at->format('d M Y H:i') }}</small>
                            @endif
                        </div>
                    </div>

                    <div class="timeline-item {{ $pendaftar && $pendaftar->status == 'LULUS' ? 'completed' : '' }}">
                        <div class="timeline-marker {{ $pendaftar && $pendaftar->status == 'LULUS' ? 'bg-success' : 'bg-secondary' }}">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Pengumuman Kelulusan</h6>
                            <p class="text-muted">Hasil seleksi diumumkan</p>
                            @if($pendaftar && $pendaftar->status == 'LULUS')
                                <small class="text-muted">Selamat! Anda diterima</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Cards -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card-modern">
                        <h5>Langkah Selanjutnya</h5>
                        @if(!$pendaftar)
                            <p class="text-muted">Mulai dengan mengisi form pendaftaran</p>
                            <a href="{{ route('pendaftar.form') }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i>
                                Isi Form Pendaftaran
                            </a>
                        @elseif($pendaftar->status == 'DRAFT')
                            <p class="text-muted">Lengkapi dan submit form pendaftaran Anda</p>
                            <a href="{{ route('pendaftar.form') }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i>
                                Lengkapi Form
                            </a>
                        @elseif($pendaftar->status == 'SUBMITTED')
                            <p class="text-muted">Menunggu verifikasi administrasi</p>
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-clock me-1"></i>
                                Menunggu Verifikasi
                            </button>
                        @elseif($pendaftar->status == 'VERIFIED' && (!$pembayaran || $pembayaran->status != 'VERIFIED'))
                            <p class="text-muted">Lakukan pembayaran biaya pendaftaran</p>
                            <a href="{{ route('pendaftar.pembayaran') }}" class="btn btn-primary">
                                <i class="fas fa-credit-card me-1"></i>
                                Bayar Sekarang
                            </a>
                        @elseif($pendaftar->status == 'PAID')
                            <p class="text-muted">Menunggu pengumuman hasil seleksi</p>
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-clock me-1"></i>
                                Menunggu Pengumuman
                            </button>
                        @elseif($pendaftar->status == 'LULUS')
                            <p class="text-muted">Selamat! Anda diterima di SMK Bakti Nusantara</p>
                            <a href="{{ route('pendaftar.cetak-kartu') }}" class="btn btn-success">
                                <i class="fas fa-download me-1"></i>
                                Cetak Kartu Peserta
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card-modern">
                        <h5>Informasi Penting</h5>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Jadwal Pendaftaran:</strong><br>
                            Gelombang 1: 1 Jan - 31 Mar {{ date('Y') }}<br>
                            Gelombang 2: 1 Apr - 30 Jun {{ date('Y') }}<br>
                            Gelombang 3: 1 Jul - 31 Agu {{ date('Y') }}
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Biaya Pendaftaran:</strong><br>
                            Rp 500.000 (bisa dicicil)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 1rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--border-color);
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.75rem;
}

.timeline-content {
    margin-left: 1rem;
}

.timeline-item.completed .timeline-content h6 {
    color: var(--primary-purple);
}
</style>
@endsection