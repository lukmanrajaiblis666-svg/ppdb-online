@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2">🎉 Selamat Datang, {{ auth()->user()->name }}!</h2>
                    <p class="mb-0">Sistem Penerimaan Peserta Didik Baru - Tahun {{ date('Y') }}</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="bg-white text-primary rounded p-3 d-inline-block">
                        <h4 class="mb-0">{{ now()->translatedFormat('l, d F Y') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Total Pendaftar</h6>
                        <h3 class="fw-bold text-primary">{{ $stats['total_pendaftar'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-primary rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">👥</span>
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
                        <h6 class="card-title text-muted mb-2">Pendaftar Hari Ini</h6>
                        <h3 class="fw-bold text-success">{{ $stats['pendaftar_baru'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-success rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">🆕</span>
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
                        <h6 class="card-title text-muted mb-2">Lulus Administrasi</h6>
                        <h3 class="fw-bold text-info">{{ $stats['lulus_administrasi'] }}</h3>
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
                        <h6 class="card-title text-muted mb-2">Sudah Bayar</h6>
                        <h3 class="fw-bold text-warning">{{ $stats['sudah_bayar'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-warning rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">💰</span>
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
            <div class="card-header bg-transparent">
                <h5 class="card-title mb-0">📋 Pendaftar Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-custom">
                        <thead>
                            <tr>
                                <th>No. Pendaftaran</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftars as $pendaftar)
                            <tr>
                                <td>
                                    <strong class="text-primary">{{ $pendaftar->no_pendaftaran }}</strong>
                                </td>
                                <td>
                                    @if($pendaftar->dataSiswa)
                                        {{ $pendaftar->dataSiswa->nama }}
                                    @else
                                        <span class="text-muted">Data belum lengkap</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-custom">{{ $pendaftar->jurusan->kode }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'SUBMIT' => 'bg-warning',
                                            'ADM_PASS' => 'bg-success',
                                            'ADM_REJECT' => 'bg-danger',
                                            'PAID' => 'bg-info',
                                            'LULUS' => 'bg-primary',
                                            'TIDAK_LULUS' => 'bg-secondary',
                                            'CADANGAN' => 'bg-light text-dark'
                                        ][$pendaftar->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $statusClass }}">
                                        {{ $pendaftar->getStatusTextAttribute() }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $pendaftar->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    📭 Belum ada pendaftar
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header bg-transparent">
                <h5 class="card-title mb-0">📊 Statistik Jurusan</h5>
            </div>
            <div class="card-body">
                @php
                    $jurusanStats = \App\Models\Jurusan::withCount(['pendaftars'])->get();
                @endphp
                
                @foreach($jurusanStats as $jurusan)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-semibold">{{ $jurusan->kode }}</span>
                        <span class="text-muted small">{{ $jurusan->pendaftars_count }} / {{ $jurusan->kuota }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        @php
                            $percentage = $jurusan->kuota > 0 ? min(100, ($jurusan->pendaftars_count / $jurusan->kuota) * 100) : 0;
                        @endphp
                        <div class="progress-bar" 
                             style="width: {{ $percentage }}%; background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));">
                        </div>
                    </div>
                    <small class="text-muted">{{ $jurusan->nama }}</small>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="card card-custom mt-4">
            <div class="card-header bg-transparent">
                <h5 class="card-title mb-0">⚡ Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.data-pendaftar') }}" class="btn btn-primary-custom">
                        👥 Kelola Pendaftar
                    </a>
                    <button class="btn btn-outline-primary">
                        📄 Generate Laporan
                    </button>
                    <button class="btn btn-outline-primary">
                        ⚙️ Pengaturan Sistem
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection