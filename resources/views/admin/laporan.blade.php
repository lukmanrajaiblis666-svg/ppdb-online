@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📈 Laporan PPDB</h2>
            <p class="mb-0">Laporan dan statistik penerimaan peserta didik baru</p>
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
                        <h6 class="card-title text-muted mb-2">Lulus Administrasi</h6>
                        <h3 class="fw-bold text-success">{{ $stats['lulus_adm'] }}</h3>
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
                        <h6 class="card-title text-muted mb-2">Sudah Bayar</h6>
                        <h3 class="fw-bold text-info">{{ $stats['sudah_bayar'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-info rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">💰</span>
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
                        <h6 class="card-title text-muted mb-2">Lulus Seleksi</h6>
                        <h3 class="fw-bold text-warning">{{ $stats['lulus_seleksi'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-warning rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">🎓</span>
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
                <h5 class="card-title mb-0">📊 Statistik Per Jurusan</h5>
            </div>
            <div class="card-body">
                @if($jurusan_stats->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Jurusan</th>
                                    <th>Kuota</th>
                                    <th>Pendaftar</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jurusan_stats as $jurusan)
                                <tr>
                                    <td><span class="badge badge-custom">{{ $jurusan->kode }}</span></td>
                                    <td>{{ $jurusan->nama }}</td>
                                    <td>{{ $jurusan->kuota }}</td>
                                    <td>{{ $jurusan->pendaftars_count }}</td>
                                    <td>
                                        @php
                                            $percentage = $jurusan->kuota > 0 ? round(($jurusan->pendaftars_count / $jurusan->kuota) * 100, 1) : 0;
                                        @endphp
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" style="width: {{ min(100, $percentage) }}%">
                                                {{ $percentage }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada data jurusan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📄 Export Laporan</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-info" onclick="printReport()">🖨️ Cetak Laporan</button>
                    <a href="{{ route('admin.export-excel') }}" class="btn btn-outline-primary">📊 Export Excel</a>
                    <a href="{{ route('admin.export-pdf') }}" class="btn btn-outline-danger">📄 Export PDF</a>
                    <button class="btn btn-outline-success" onclick="showNotificationModal()">📧 Kirim Notifikasi</button>
                </div>
            </div>
        </div>
        
        <div class="card card-custom mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">📅 Filter Periode</h5>
            </div>
            <div class="card-body">
                <form id="filterForm">
                    <div class="mb-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="dari_tanggal" class="form-control" id="dari_tanggal">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="sampai_tanggal" class="form-control" id="sampai_tanggal">
                    </div>
                    <button type="button" onclick="applyFilter()" class="btn btn-primary-custom w-100">Filter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Notification Modal -->
<div class="modal fade" id="notificationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📧 Kirim Notifikasi Massal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="notificationForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jenis Notifikasi</label>
                        <select name="type" class="form-control" required>
                            <option value="email">📧 Email</option>
                            <option value="whatsapp">📱 WhatsApp</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea name="message" class="form-control" rows="4" required placeholder="Masukkan pesan notifikasi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Notifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function printReport() {
    const printContent = `
        <html>
        <head>
            <title>Laporan PPDB {{ date('Y') }}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .stats { display: flex; justify-content: space-around; margin: 20px 0; }
                .stat-box { text-align: center; padding: 15px; border: 1px solid #ddd; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>LAPORAN PPDB {{ date('Y') }}</h1>
                <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
            </div>
            
            <div class="stats">
                <div class="stat-box">
                    <h3>{{ $stats['total_pendaftar'] }}</h3>
                    <p>Total Pendaftar</p>
                </div>
                <div class="stat-box">
                    <h3>{{ $stats['lulus_adm'] }}</h3>
                    <p>Lulus Administrasi</p>
                </div>
                <div class="stat-box">
                    <h3>{{ $stats['sudah_bayar'] }}</h3>
                    <p>Sudah Bayar</p>
                </div>
                <div class="stat-box">
                    <h3>{{ $stats['lulus_seleksi'] }}</h3>
                    <p>Lulus Seleksi</p>
                </div>
            </div>
            
            <h3>Statistik Per Jurusan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jurusan</th>
                        <th>Kuota</th>
                        <th>Pendaftar</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jurusan_stats as $jurusan)
                    <tr>
                        <td>{{ $jurusan->kode }}</td>
                        <td>{{ $jurusan->nama }}</td>
                        <td>{{ $jurusan->kuota }}</td>
                        <td>{{ $jurusan->pendaftars_count }}</td>
                        <td>{{ $jurusan->kuota > 0 ? round(($jurusan->pendaftars_count / $jurusan->kuota) * 100, 1) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </body>
        </html>
    `;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.print();
}

function showNotificationModal() {
    new bootstrap.Modal(document.getElementById('notificationModal')).show();
}

function applyFilter() {
    const dariTanggal = document.getElementById('dari_tanggal').value;
    const sampaiTanggal = document.getElementById('sampai_tanggal').value;
    
    // Update export links with filter parameters
    const excelLink = document.querySelector('a[href*="export-excel"]');
    const pdfLink = document.querySelector('a[href*="export-pdf"]');
    
    let params = new URLSearchParams();
    if (dariTanggal) params.append('dari_tanggal', dariTanggal);
    if (sampaiTanggal) params.append('sampai_tanggal', sampaiTanggal);
    
    const queryString = params.toString();
    excelLink.href = '{{ route("admin.export-excel") }}' + (queryString ? '?' + queryString : '');
    pdfLink.href = '{{ route("admin.export-pdf") }}' + (queryString ? '?' + queryString : '');
    
    // Reload page with filter
    window.location.href = '{{ route("admin.laporan") }}' + (queryString ? '?' + queryString : '');
}

document.getElementById('notificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Fitur notifikasi massal akan segera tersedia!');
    bootstrap.Modal.getInstance(document.getElementById('notificationModal')).hide();
});
</script>
@endsection