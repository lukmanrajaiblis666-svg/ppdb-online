@extends('layouts.app')

@section('title', 'Rekap Keuangan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📊 Rekap Keuangan</h2>
            <p class="mb-0">Laporan pemasukan biaya pendaftaran per gelombang/jurusan/periode</p>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-primary">{{ $rekap_gelombang->sum('jumlah') }}</h4>
                <small>Total Siswa Bayar</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-success">Rp {{ number_format($rekap_gelombang->sum('total'), 0, ',', '.') }}</h4>
                <small>Total Pemasukan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-info">{{ $rekap_gelombang->count() }}</h4>
                <small>Gelombang Aktif</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-warning">{{ $rekap_jurusan->count() }}</h4>
                <small>Jurusan</small>
            </div>
        </div>
    </div>
</div>

<!-- Export Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📈 Export Laporan</h5>
            </div>
            <div class="card-body">
                <div class="btn-group me-2">
                    <button onclick="printReport()" class="btn btn-info">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <a href="{{ route('keuangan.export-rekap', array_merge(['type' => 'pdf'], request()->query())) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="{{ route('keuangan.export-rekap', array_merge(['type' => 'excel'], request()->query())) }}" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                </div>
                <button onclick="generateChart()" class="btn btn-outline-primary">
                    <i class="fas fa-chart-bar"></i> Lihat Grafik
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📊 Rekap Per Gelombang</h5>
            </div>
            <div class="card-body">
                @if($rekap_gelombang->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Gelombang</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekap_gelombang as $item)
                                <tr>
                                    <td><strong>{{ $item->nama }}</strong></td>
                                    <td><span class="badge bg-info">{{ $item->jumlah }} siswa</span></td>
                                    <td><strong class="text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th>Total</th>
                                    <th><span class="badge bg-primary">{{ $rekap_gelombang->sum('jumlah') }} siswa</span></th>
                                    <th><strong>Rp {{ number_format($rekap_gelombang->sum('total'), 0, ',', '.') }}</strong></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <span style="font-size: 3rem;">📭</span>
                        <p class="text-muted mt-2">Belum ada data pembayaran</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">🎓 Rekap Per Jurusan</h5>
            </div>
            <div class="card-body">
                @if($rekap_jurusan->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Jurusan</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekap_jurusan as $item)
                                <tr>
                                    <td><strong>{{ $item->nama }}</strong></td>
                                    <td><span class="badge bg-info">{{ $item->jumlah }} siswa</span></td>
                                    <td><strong class="text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <th>Total</th>
                                    <th><span class="badge bg-success">{{ $rekap_jurusan->sum('jumlah') }} siswa</span></th>
                                    <th><strong>Rp {{ number_format($rekap_jurusan->sum('total'), 0, ',', '.') }}</strong></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <span style="font-size: 3rem;">📭</span>
                        <p class="text-muted mt-2">Belum ada data pembayaran</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Rekap Per Periode -->
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📅 Rekap Per Periode</h5>
            </div>
            <div class="card-body">
                @if(isset($rekap_periode) && $rekap_periode->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekap_periode as $item)
                                <tr>
                                    <td><strong>{{ date('M Y', mktime(0, 0, 0, $item->bulan, 1, $item->tahun)) }}</strong></td>
                                    <td><span class="badge bg-info">{{ $item->jumlah }}</span></td>
                                    <td><strong class="text-success">{{ number_format($item->total / 1000000, 1) }}M</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-alt fa-2x text-muted mb-2"></i>
                        <p class="text-muted small">Belum ada data periode</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function printReport() {
    window.print();
}

function generateChart() {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Grafik Pemasukan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    
    const chartModal = new bootstrap.Modal(modal);
    chartModal.show();
    
    const gelombangData = @json($rekap_gelombang);
    
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: gelombangData.map(item => item.nama),
            datasets: [{
                label: 'Pemasukan (Juta Rupiah)',
                data: gelombangData.map(item => item.total / 1000000),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value + 'M';
                        }
                    }
                }
            }
        }
    });
}
</script>

<style>
@media print {
    /* Hide elements that shouldn't be printed */
    .navbar, .sidebar-custom, .btn, .card-header, .welcome-banner, 
    .pagination, .alert, .modal, .dropdown, .nav, .navbar-nav,
    .btn-group, .form-control, .input-group, .filter-section {
        display: none !important;
    }
    
    /* Reset layout for print */
    body {
        padding-top: 0 !important;
        background: white !important;
        font-size: 12px;
    }
    
    .container-fluid, .row, .col-md-9, .col-lg-10 {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
        margin: 10px 0 !important;
    }
    
    .card-body {
        padding: 10px !important;
    }
    
    .table {
        font-size: 11px !important;
    }
    
    .table th, .table td {
        padding: 4px !important;
        border: 1px solid #000 !important;
    }
    
    /* Add print header */
    body::before {
        content: "REKAP KEUANGAN PPDB {{ date('Y') }}";
        display: block;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #000;
    }
}
</style>

@endsection