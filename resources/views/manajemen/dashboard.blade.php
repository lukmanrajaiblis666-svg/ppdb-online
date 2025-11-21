@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="welcome-banner d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-2">📊 Dashboard Eksekutif Kepala Sekolah</h2>
                    <p class="mb-0">KPI Ringkas PPDB Online - {{ date('Y') }}</p>
                </div>
                <div>
                    <a href="{{ route('manajemen.print-dashboard') }}" class="btn btn-light btn-sm" target="_blank">
                        🖨️ Cetak Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="mb-2" style="font-size: 1.5rem;">👥</div>
                    <h4 class="text-primary">{{ $stats['total_pendaftar'] ?? 0 }}/{{ $stats['total_kuota'] ?? 0 }}</h4>
                    <p class="mb-1">Pendaftar vs Kuota</p>
                    <small class="text-muted">{{ number_format($stats['rasio_pendaftar_kuota'] ?? 0, 1) }}% dari kuota</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="mb-2" style="font-size: 1.5rem;">✅</div>
                    <h4 class="text-success">{{ $stats['terverifikasi'] ?? 0 }}</h4>
                    <p class="mb-1">Terverifikasi</p>
                    <small class="text-muted">{{ number_format($stats['rasio_terverifikasi'] ?? 0, 1) }}% dari total</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="mb-2" style="font-size: 1.5rem;">💰</div>
                    <h4 class="text-info">{{ $stats['sudah_bayar'] ?? 0 }}</h4>
                    <p class="mb-1">Sudah Bayar</p>
                    <small class="text-muted">{{ number_format((($stats['sudah_bayar'] ?? 0) / max($stats['total_pendaftar'] ?? 1, 1)) * 100, 1) }}%</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="mb-2" style="font-size: 1.5rem;">🎓</div>
                    <h4 class="text-warning">{{ $stats['lulus_seleksi'] ?? 0 }}</h4>
                    <p class="mb-1">Lulus Seleksi</p>
                    <small class="text-muted">{{ number_format((($stats['lulus_seleksi'] ?? 0) / max($stats['total_pendaftar'] ?? 1, 1)) * 100, 1) }}%</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>📈 Tren Harian (7 Hari Terakhir)</h5>
                </div>
                <div class="card-body">
                    <canvas id="dailyChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>🗺️ Komposisi Asal Wilayah</h5>
                </div>
                <div class="card-body">
                    <canvas id="wilayahChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Jurusan Stats -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>🎯 Status Pendaftaran per Jurusan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Jurusan</th>
                                    <th>Pendaftar</th>
                                    <th>Kuota</th>
                                    <th>Rasio</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jurusan_stats as $jurusan)
                                <tr>
                                    <td>{{ $jurusan['nama'] }}</td>
                                    <td>{{ $jurusan['jumlah'] }}</td>
                                    <td>{{ $jurusan['kuota'] }}</td>
                                    <td>{{ number_format($jurusan['rasio'], 1) }}%</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $jurusan['rasio'] > 100 ? 'bg-danger' : ($jurusan['rasio'] > 80 ? 'bg-warning' : 'bg-success') }}" 
                                                 style="width: {{ min($jurusan['rasio'], 100) }}%">
                                                {{ number_format($jurusan['rasio'], 0) }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Summary -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>📋 Indikator Kinerja Utama</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h4 class="{{ $stats['rasio_pendaftar_kuota'] > 100 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($stats['rasio_pendaftar_kuota'] ?? 0, 1) }}%
                                </h4>
                                <small class="text-muted">Tingkat Peminat</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h4 class="text-primary">{{ number_format($stats['rasio_terverifikasi'] ?? 0, 1) }}%</h4>
                                <small class="text-muted">Tingkat Verifikasi</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h4 class="text-success">{{ number_format((($stats['sudah_bayar'] ?? 0) / max($stats['total_pendaftar'] ?? 1, 1)) * 100, 1) }}%</h4>
                                <small class="text-muted">Tingkat Pembayaran</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <h4 class="text-info">{{ count($jurusan_stats) }}</h4>
                                <small class="text-muted">Jurusan Tersedia</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart untuk tren harian
const dailyData = @json($daily_stats);
const dailyCtx = document.getElementById('dailyChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'bar',
    data: {
        labels: dailyData.map(item => item.tanggal),
        datasets: [{
            label: 'Pendaftar Baru',
            data: dailyData.map(item => item.jumlah),
            backgroundColor: 'rgba(74, 144, 226, 0.8)',
            borderColor: '#4a90e2',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Chart untuk komposisi asal wilayah
const wilayahData = @json($asal_sekolah_stats);
const wilayahCtx = document.getElementById('wilayahChart').getContext('2d');
const colors = ['#4a90e2', '#28a745', '#ffc107', '#dc3545', '#6f42c1'];

new Chart(wilayahCtx, {
    type: 'pie',
    data: {
        labels: wilayahData.map(item => item.wilayah),
        datasets: [{
            data: wilayahData.map(item => item.jumlah),
            backgroundColor: colors.slice(0, wilayahData.length),
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    usePointStyle: true,
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
});
</script>

<style>
.card-custom {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-radius: 8px;
}

.welcome-banner {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.progress {
    background-color: #e9ecef;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}
</style>
@endsection