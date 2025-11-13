@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard Manajemen</h2>
                <span class="badge bg-info">{{ auth()->user()->role }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $stats['total_pendaftar'] ?? 0 }}</h3>
                    <p class="mb-0">Total Pendaftar</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $stats['pending_verifikasi'] ?? 0 }}</h3>
                    <p class="mb-0">Pending Verifikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $stats['terverifikasi'] ?? 0 }}</h3>
                    <p class="mb-0">Terverifikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $stats['sudah_bayar'] ?? 0 }}</h3>
                    <p class="mb-0">Sudah Bayar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Statistik Pendaftaran</h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-5">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Grafik statistik pendaftaran akan ditampilkan di sini</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Distribusi Jurusan</h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-5">
                        <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Pie chart distribusi jurusan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex align-items-center">
                            <i class="fas fa-user-plus text-primary me-3"></i>
                            <div>
                                <strong>{{ $stats['total_pendaftar'] ?? 0 }} pendaftar terdaftar</strong>
                                <small class="d-block text-muted">Total keseluruhan</small>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <i class="fas fa-clock text-warning me-3"></i>
                            <div>
                                <strong>{{ $stats['pending_verifikasi'] ?? 0 }} menunggu verifikasi</strong>
                                <small class="d-block text-muted">Perlu ditindaklanjuti</small>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <div>
                                <strong>{{ $stats['terverifikasi'] ?? 0 }} sudah terverifikasi</strong>
                                <small class="d-block text-muted">Proses berjalan lancar</small>
                            </div>
                        </div>
                        <div class="list-group-item d-flex align-items-center">
                            <i class="fas fa-money-bill text-info me-3"></i>
                            <div>
                                <strong>{{ $stats['sudah_bayar'] ?? 0 }} sudah bayar</strong>
                                <small class="d-block text-muted">Siap untuk tahap selanjutnya</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection