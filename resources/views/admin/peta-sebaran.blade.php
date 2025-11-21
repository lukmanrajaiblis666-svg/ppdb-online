@extends('layouts.app')

@section('title', 'Peta Sebaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">🗺️ Peta Sebaran Pendaftar</h2>
            <p class="mb-0">Visualisasi interaktif domisili pendaftar per kecamatan/kelurahan/jurusan</p>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-2">
                        <select id="filterJurusan" class="form-control form-control-sm">
                            <option value="">Semua Jurusan</option>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}">{{ $jurusan->kode }} - {{ $jurusan->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filterKecamatan" class="form-control form-control-sm">
                            <option value="">Semua Kecamatan</option>
                            @foreach($kecamatans as $kecamatan)
                                <option value="{{ $kecamatan }}">{{ $kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filterKelurahan" class="form-control form-control-sm">
                            <option value="">Semua Kelurahan</option>
                            @foreach($kelurahans as $kelurahan)
                                <option value="{{ $kelurahan }}">{{ $kelurahan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filterStatus" class="form-control form-control-sm">
                            <option value="">Semua Status</option>
                            <option value="SUBMIT">Pending</option>
                            <option value="ADM_PASS">Lulus Adm</option>
                            <option value="PAID">Sudah Bayar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary btn-sm" onclick="updateMap()">
                            <i class="fas fa-sync"></i> Update
                        </button>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-success" onclick="exportExcel()">
                                📊 Excel
                            </button>
                            <button type="button" class="btn btn-danger" onclick="exportPdf()">
                                📄 PDF
                            </button>
                            <button type="button" class="btn btn-info" onclick="resetMap()">
                                🔄 Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Peta -->
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5>🗺️ Peta Interaktif</h5>
            </div>
            <div class="card-body">
                <div id="map" style="height: 500px; border-radius: 10px;"></div>
            </div>
        </div>
    </div>
    
    <!-- Agregasi Data -->
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>📊 Agregasi Data</h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="showAggregation('kecamatan')">Kecamatan</button>
                    <button class="btn btn-outline-success" onclick="showAggregation('jurusan')">Jurusan</button>
                    <button class="btn btn-outline-info" onclick="showAggregation('status')">Status</button>
                </div>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <div id="agregasiData">
                    <div id="kecamatanData">
                        <h6><i class="fas fa-map-marker-alt"></i> Per Kecamatan:</h6>
                        @foreach($sebaran_kecamatan as $kecamatan => $jumlah)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">{{ $kecamatan }}</span>
                            <div>
                                <span class="badge bg-primary">{{ $jumlah }}</span>
                                <div class="progress mt-1" style="height: 4px; width: 60px;">
                                    <div class="progress-bar bg-primary" style="width: {{ ($jumlah / $total_pendaftar) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div id="jurusanData" style="display: none;">
                        <h6><i class="fas fa-graduation-cap"></i> Per Jurusan:</h6>
                        @foreach($sebaran_jurusan as $jurusan => $jumlah)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">{{ $jurusan }}</span>
                            <div>
                                <span class="badge bg-success">{{ $jumlah }}</span>
                                <div class="progress mt-1" style="height: 4px; width: 60px;">
                                    <div class="progress-bar bg-success" style="width: {{ ($jumlah / $total_pendaftar) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div id="statusData" style="display: none;">
                        <h6><i class="fas fa-chart-pie"></i> Per Status:</h6>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Pending</span>
                            <div>
                                <span class="badge bg-warning" id="statusPending">{{ $status_stats['SUBMIT'] ?? 0 }}</span>
                                <div class="progress mt-1" style="height: 4px; width: 60px;">
                                    <div class="progress-bar bg-warning" style="width: {{ $total_pendaftar > 0 ? (($status_stats['SUBMIT'] ?? 0) / $total_pendaftar) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Lulus Adm</span>
                            <div>
                                <span class="badge bg-success" id="statusLulus">{{ $status_stats['ADM_PASS'] ?? 0 }}</span>
                                <div class="progress mt-1" style="height: 4px; width: 60px;">
                                    <div class="progress-bar bg-success" style="width: {{ $total_pendaftar > 0 ? (($status_stats['ADM_PASS'] ?? 0) / $total_pendaftar) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Sudah Bayar</span>
                            <div>
                                <span class="badge bg-info" id="statusBayar">{{ $status_stats['PAID'] ?? 0 }}</span>
                                <div class="progress mt-1" style="height: 4px; width: 60px;">
                                    <div class="progress-bar bg-info" style="width: {{ $total_pendaftar > 0 ? (($status_stats['PAID'] ?? 0) / $total_pendaftar) * 100 : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card card-custom mt-3">
            <div class="card-header">
                <h5>📈 Statistik Real-time</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-primary" id="totalPendaftar">{{ $total_pendaftar }}</h4>
                        <small class="text-muted">Total</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success" id="totalKecamatan">{{ count($kecamatans) }}</h4>
                        <small class="text-muted">Kecamatan</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-info" id="totalKelurahan">{{ count($kelurahans) }}</h4>
                        <small class="text-muted">Kelurahan</small>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <small class="text-muted">Terakhir update: <span id="lastUpdate">{{ now()->format('H:i:s') }}</span></small>
                </div>
            </div>
        </div>
        
        <!-- Legend -->
        <div class="card card-custom mt-3">
            <div class="card-header">
                <h6>🎨 Legend Jurusan</h6>
            </div>
            <div class="card-body p-2">
                @foreach($jurusans as $jurusan)
                @php
                    $jumlahSiswa = $sebaran_jurusan->get($jurusan->nama, 0);
                    $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98FB98', '#F0E68C', '#FFB6C1', '#87CEEB'];
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center">
                        <div class="legend-color" style="background: {{ $colors[$loop->index % 10] }}"></div>
                        <small class="fw-bold">{{ $jurusan->kode }}</small>
                        <small class="text-muted ms-1">- {{ $jurusan->nama }}</small>
                    </div>
                    <div>
                        <span class="badge" style="background: {{ $colors[$loop->index % 10] }}; color: white;">{{ $jumlahSiswa }}</span>
                        @if($total_pendaftar > 0)
                        <small class="text-muted">({{ number_format(($jumlahSiswa / $total_pendaftar) * 100, 1) }}%)</small>
                        @endif
                    </div>
                </div>
                @endforeach
                <hr class="my-2">
                <div class="text-center">
                    <small class="text-muted"><strong>Total: {{ $total_pendaftar }} siswa</strong></small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// Data pendaftar dengan koordinat
const pendaftarData = @json($pendaftar_coordinates);

// Inisialisasi peta
const map = L.map('map').setView([-6.9175, 107.6191], 11); // Bandung sebagai center

// Tambahkan tile layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Warna untuk setiap jurusan
const jurusanColors = {
    @foreach($jurusans as $index => $jurusan)
    '{{ $jurusan->kode }}': '{{ ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98FB98', '#F0E68C', '#FFB6C1', '#87CEEB'][$index % 10] }}',
    @endforeach
};

let markers = [];

function addMarkers(data = pendaftarData) {
    // Hapus marker lama
    markers.forEach(marker => map.removeLayer(marker));
    markers = [];
    
    // Tambahkan marker baru
    data.forEach(pendaftar => {
        if (pendaftar.latitude && pendaftar.longitude) {
            const color = jurusanColors[pendaftar.jurusan_kode] || '#95A5A6';
            
            const marker = L.circleMarker([pendaftar.latitude, pendaftar.longitude], {
                radius: 8,
                fillColor: color,
                color: '#fff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map);
            
            marker.bindPopup(`
                <div class="popup-content">
                    <strong>${pendaftar.nama}</strong><br>
                    <small class="text-muted">No: ${pendaftar.no_pendaftaran}</small><br>
                    <span class="badge bg-info">${pendaftar.jurusan_nama}</span><br>
                    <i class="fas fa-map-marker-alt"></i> ${pendaftar.kecamatan}, ${pendaftar.kelurahan}<br>
                    <span class="badge ${pendaftar.status === 'PAID' ? 'bg-success' : pendaftar.status === 'ADM_PASS' ? 'bg-primary' : 'bg-warning'}">
                        ${pendaftar.status === 'PAID' ? 'Sudah Bayar' : pendaftar.status === 'ADM_PASS' ? 'Lulus Adm' : 'Pending'}
                    </span>
                </div>
            `);
            
            markers.push(marker);
        }
    });
}

function updateMap() {
    const jurusan = document.getElementById('filterJurusan').value;
    const kecamatan = document.getElementById('filterKecamatan').value;
    const kelurahan = document.getElementById('filterKelurahan').value;
    const status = document.getElementById('filterStatus').value;
    
    let filteredData = pendaftarData;
    
    if (jurusan) {
        filteredData = filteredData.filter(p => p.jurusan_id == jurusan);
    }
    
    if (kecamatan) {
        filteredData = filteredData.filter(p => p.kecamatan === kecamatan);
    }
    
    if (kelurahan) {
        filteredData = filteredData.filter(p => p.kelurahan === kelurahan);
    }
    
    if (status) {
        filteredData = filteredData.filter(p => p.status === status);
    }
    
    addMarkers(filteredData);
    updateAggregation(filteredData);
    updateStatistics(filteredData);
    
    // Update last update time
    document.getElementById('lastUpdate').textContent = new Date().toLocaleTimeString();
}

function resetMap() {
    document.getElementById('filterJurusan').value = '';
    document.getElementById('filterKecamatan').value = '';
    document.getElementById('filterKelurahan').value = '';
    document.getElementById('filterStatus').value = '';
    updateMap();
}

function exportExcel() {
    const params = new URLSearchParams();
    params.append('export', 'excel');
    params.append('jurusan', document.getElementById('filterJurusan').value);
    params.append('kecamatan', document.getElementById('filterKecamatan').value);
    params.append('kelurahan', document.getElementById('filterKelurahan').value);
    params.append('status', document.getElementById('filterStatus').value);
    window.location.href = '{{ route("admin.peta-sebaran") }}?' + params.toString();
}

function exportPdf() {
    const params = new URLSearchParams();
    params.append('export', 'pdf');
    params.append('jurusan', document.getElementById('filterJurusan').value);
    params.append('kecamatan', document.getElementById('filterKecamatan').value);
    params.append('kelurahan', document.getElementById('filterKelurahan').value);
    params.append('status', document.getElementById('filterStatus').value);
    window.location.href = '{{ route("admin.peta-sebaran") }}?' + params.toString();
}

function showAggregation(type) {
    document.getElementById('kecamatanData').style.display = type === 'kecamatan' ? 'block' : 'none';
    document.getElementById('jurusanData').style.display = type === 'jurusan' ? 'block' : 'none';
    document.getElementById('statusData').style.display = type === 'status' ? 'block' : 'none';
    
    // Update active button
    document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

function updateStatistics(data) {
    document.getElementById('totalPendaftar').textContent = data.length;
    
    const uniqueKecamatan = [...new Set(data.map(p => p.kecamatan).filter(k => k && k !== 'N/A'))];
    const uniqueKelurahan = [...new Set(data.map(p => p.kelurahan).filter(k => k && k !== 'N/A'))];
    
    document.getElementById('totalKecamatan').textContent = uniqueKecamatan.length;
    document.getElementById('totalKelurahan').textContent = uniqueKelurahan.length;
    
    // Update status counts
    const statusCounts = data.reduce((acc, p) => {
        acc[p.status] = (acc[p.status] || 0) + 1;
        return acc;
    }, {});
    
    document.getElementById('statusPending').textContent = statusCounts['SUBMIT'] || 0;
    document.getElementById('statusLulus').textContent = statusCounts['ADM_PASS'] || 0;
    document.getElementById('statusBayar').textContent = statusCounts['PAID'] || 0;
}

function updateAggregation(data) {
    const kecamatanCount = {};
    const jurusanCount = {};
    const statusCount = {};
    
    data.forEach(pendaftar => {
        if (pendaftar.kecamatan && pendaftar.kecamatan !== 'N/A') {
            kecamatanCount[pendaftar.kecamatan] = (kecamatanCount[pendaftar.kecamatan] || 0) + 1;
        }
        if (pendaftar.jurusan_nama && pendaftar.jurusan_nama !== 'N/A') {
            jurusanCount[pendaftar.jurusan_nama] = (jurusanCount[pendaftar.jurusan_nama] || 0) + 1;
        }
        statusCount[pendaftar.status] = (statusCount[pendaftar.status] || 0) + 1;
    });
    
    // Update kecamatan data
    let kecamatanHtml = '<h6><i class="fas fa-map-marker-alt"></i> Per Kecamatan:</h6>';
    Object.entries(kecamatanCount).sort((a, b) => b[1] - a[1]).forEach(([kecamatan, jumlah]) => {
        const percentage = ((jumlah / data.length) * 100).toFixed(1);
        kecamatanHtml += `<div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small">${kecamatan}</span>
            <div>
                <span class="badge bg-primary">${jumlah}</span>
                <div class="progress mt-1" style="height: 4px; width: 60px;">
                    <div class="progress-bar bg-primary" style="width: ${percentage}%"></div>
                </div>
            </div>
        </div>`;
    });
    
    // Update jurusan data
    let jurusanHtml = '<h6><i class="fas fa-graduation-cap"></i> Per Jurusan:</h6>';
    Object.entries(jurusanCount).sort((a, b) => b[1] - a[1]).forEach(([jurusan, jumlah]) => {
        const percentage = ((jumlah / data.length) * 100).toFixed(1);
        jurusanHtml += `<div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small">${jurusan}</span>
            <div>
                <span class="badge bg-success">${jumlah}</span>
                <div class="progress mt-1" style="height: 4px; width: 60px;">
                    <div class="progress-bar bg-success" style="width: ${percentage}%"></div>
                </div>
            </div>
        </div>`;
    });
    
    // Update status data
    let statusHtml = '<h6><i class="fas fa-chart-pie"></i> Per Status:</h6>';
    statusHtml += `<div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small">Pending</span>
        <span class="badge bg-warning">${statusCount['SUBMIT'] || 0}</span>
    </div>`;
    statusHtml += `<div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small">Lulus Adm</span>
        <span class="badge bg-success">${statusCount['ADM_PASS'] || 0}</span>
    </div>`;
    statusHtml += `<div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small">Sudah Bayar</span>
        <span class="badge bg-info">${statusCount['PAID'] || 0}</span>
    </div>`;
    
    document.getElementById('kecamatanData').innerHTML = kecamatanHtml;
    document.getElementById('jurusanData').innerHTML = jurusanHtml;
    document.getElementById('statusData').innerHTML = statusHtml;
}

// Inisialisasi peta dengan semua data
addMarkers();

// Auto refresh every 5 minutes
setInterval(() => {
    if (document.visibilityState === 'visible') {
        location.reload();
    }
}, 300000);
</script>

<style>
.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 5px;
    border: 1px solid #fff;
}

.popup-content {
    font-size: 12px;
    line-height: 1.4;
}

.popup-content .badge {
    font-size: 10px;
    margin: 2px 0;
}

.leaflet-popup-content {
    margin: 8px 12px;
}

.btn-group .btn.active {
    background-color: #007bff;
    color: white;
}
</style>
@endsection