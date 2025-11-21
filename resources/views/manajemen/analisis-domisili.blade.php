@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>🗺️ Analisis Domisili Pendaftar</h2>
                <a href="{{ route('manajemen.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $total_pendaftar }}</h3>
                    <p class="mb-0">Total Pendaftar</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ count($domisili_stats) }}</h3>
                    <p class="mb-0">Kota/Kabupaten</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $kota_terbanyak['kota'] ?? '-' }}</h3>
                    <p class="mb-0">Kota Terbanyak</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $kota_terbanyak['jumlah'] ?? 0 }}</h3>
                    <p class="mb-0">Jumlah Pendaftar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Analysis -->
    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>📊 Detail Sebaran per Wilayah</h5>
                </div>
                <div class="card-body">
                    @if(count($domisili_stats) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Kota/Kabupaten</th>
                                        <th>Jumlah Pendaftar</th>
                                        <th>Persentase</th>
                                        <th>Visualisasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($domisili_stats as $index => $data)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $data['kota'] }}</strong></td>
                                        <td>{{ $data['jumlah'] }} orang</td>
                                        <td>{{ number_format($data['persentase'], 1) }}%</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-primary" role="progressbar" 
                                                     style="width: {{ $data['persentase'] }}%">
                                                    {{ number_format($data['persentase'], 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <span style="font-size: 4rem;">📍</span>
                            <h5 class="mt-3">Belum Ada Data Domisili</h5>
                            <p class="text-muted">Data akan muncul setelah ada pendaftar yang mengisi alamat</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>🎯 Strategi PPDB & Promosi</h5>
                </div>
                <div class="card-body">
                    @if(count($domisili_stats) > 0)
                        <div class="mb-3">
                            <h6 class="text-success">✅ Wilayah Potensial:</h6>
                            @foreach(array_slice($domisili_stats, 0, 3) as $data)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $data['kota'] }}</span>
                                <span class="badge bg-success">{{ $data['jumlah'] }} siswa</span>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="text-warning">⚠️ Perlu Promosi Lebih:</h6>
                            @foreach(array_slice($domisili_stats, -2) as $data)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $data['kota'] }}</span>
                                <span class="badge bg-warning">{{ $data['jumlah'] }} siswa</span>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="alert alert-info">
                            <strong>💡 Rekomendasi:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Fokus promosi di {{ $kota_terbanyak['kota'] ?? 'wilayah potensial' }}</li>
                                <li>Tingkatkan sosialisasi di wilayah dengan pendaftar sedikit</li>
                                <li>Pertimbangkan buka jalur khusus daerah</li>
                            </ul>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <span style="font-size: 3rem;">📈</span>
                            <p class="text-muted mt-2">Strategi akan muncul setelah ada data</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Export Options -->
            <div class="card card-custom mt-3">
                <div class="card-header">
                    <h5>📥 Export Data</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-success btn-sm" onclick="exportToExcel()">
                            📊 Export ke Excel
                        </button>
                        <a href="{{ route('manajemen.print-domisili') }}" class="btn btn-info btn-sm" target="_blank">
                            🖨️ Cetak Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportToExcel() {
    alert('Fitur export Excel akan segera tersedia');
}

function printReport() {
    window.print();
}
</script>
@endsection