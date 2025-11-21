@extends('layouts.app')

@section('title', 'Monitoring Berkas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📋 Monitoring Berkas</h2>
            <p class="mb-0">Kelengkapan berkas pendaftar dengan filter dan export</p>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-primary">{{ $pendaftars->total() }}</h4>
                <small>Total Pendaftar</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-success">{{ $pendaftars->where('status', 'ADM_PASS')->count() }}</h4>
                <small>Berkas Lengkap</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-warning">{{ $pendaftars->where('status', 'SUBMIT')->count() }}</h4>
                <small>Menunggu Verifikasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <h4 class="text-danger">{{ $pendaftars->where('status', 'ADM_REJECT')->count() }}</h4>
                <small>Berkas Ditolak</small>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama/no pendaftaran" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="jurusan" class="form-control">
                            <option value="">Semua Jurusan</option>
                            @foreach(\App\Models\Jurusan::all() as $jurusan)
                                <option value="{{ $jurusan->id }}" {{ request('jurusan') == $jurusan->id ? 'selected' : '' }}>
                                    {{ $jurusan->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="lengkap" {{ request('status') == 'lengkap' ? 'selected' : '' }}>Berkas Lengkap</option>
                            <option value="tidak_lengkap" {{ request('status') == 'tidak_lengkap' ? 'selected' : '' }}>Berkas Tidak Lengkap</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('admin.monitoring-berkas') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="btn-group">
                            <button type="button" class="btn btn-success btn-sm" onclick="exportData()">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </button>
                            <button type="button" class="btn btn-info btn-sm" onclick="printTable()">
                                <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Monitoring -->
<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5>📋 Daftar Pendaftar & Kelengkapan Berkas</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="berkasTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Pendaftaran <i class="fas fa-sort"></i></th>
                                <th>Nama <i class="fas fa-sort"></i></th>
                                <th>Jurusan <i class="fas fa-sort"></i></th>
                                <th>KTP</th>
                                <th>KK</th>
                                <th>Ijazah</th>
                                <th>Foto</th>
                                <th>Kelengkapan <i class="fas fa-sort"></i></th>
                                <th>Status <i class="fas fa-sort"></i></th>
                                <th>Tgl Daftar <i class="fas fa-sort"></i></th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftars as $index => $pendaftar)
                            <tr>
                                <td>{{ $pendaftars->firstItem() + $index }}</td>
                                <td><span class="badge bg-primary">{{ $pendaftar->no_pendaftaran }}</span></td>
                                <td>{{ $pendaftar->dataSiswa->nama ?? 'N/A' }}</td>
                                <td><span class="badge bg-info">{{ $pendaftar->jurusan->kode ?? 'N/A' }}</span></td>
                                <td>
                                    @php
                                        $hasKtp = $pendaftar->berkas->where('jenis_berkas', 'ktp')->where('status', 'approved')->count() > 0;
                                    @endphp
                                    @if($hasKtp)
                                        <span class="badge bg-success"><i class="fas fa-check"></i></span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $hasKk = $pendaftar->berkas->where('jenis_berkas', 'kk')->where('status', 'approved')->count() > 0;
                                    @endphp
                                    @if($hasKk)
                                        <span class="badge bg-success"><i class="fas fa-check"></i></span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $hasIjazah = $pendaftar->berkas->where('jenis_berkas', 'ijazah')->where('status', 'approved')->count() > 0;
                                    @endphp
                                    @if($hasIjazah)
                                        <span class="badge bg-success"><i class="fas fa-check"></i></span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $hasFoto = $pendaftar->berkas->where('jenis_berkas', 'foto')->where('status', 'approved')->count() > 0;
                                    @endphp
                                    @if($hasFoto)
                                        <span class="badge bg-success"><i class="fas fa-check"></i></span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times"></i></span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $approvedBerkas = $pendaftar->berkas->where('status', 'approved')->count();
                                        $totalBerkas = 4; // KTP, KK, Ijazah, Foto
                                        $persentase = ($approvedBerkas / $totalBerkas) * 100;
                                    @endphp
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar {{ $persentase == 100 ? 'bg-success' : ($persentase >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                             style="width: {{ $persentase }}%">
                                            {{ $approvedBerkas }}/{{ $totalBerkas }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($pendaftar->status == 'ADM_PASS')
                                        <span class="badge bg-success">Lulus</span>
                                    @elseif($pendaftar->status == 'ADM_REJECT')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td><small>{{ $pendaftar->created_at->format('d/m/Y') }}</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.detail-pendaftar', $pendaftar) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($pendaftar->status == 'SUBMIT')
                                        <button class="btn btn-outline-success btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'approve')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'reject')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="12" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>Tidak ada data pendaftar</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{ $pendaftars->links() }}
            </div>
        </div>
    </div>
</div>

<script>
function exportData() {
    const params = new URLSearchParams(window.location.search);
    params.append('export', 'excel');
    window.location.href = '{{ route("admin.monitoring-berkas") }}?' + params.toString();
}

function printTable() {
    window.print();
}

function verifikasi(pendaftarId, action) {
    if (confirm(`Yakin ingin ${action === 'approve' ? 'menyetujui' : 'menolak'} berkas ini?`)) {
        // Implementation for verification
        fetch(`/admin/verifikasi-adm/${pendaftarId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ action: action })
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
}

// DataTable untuk sorting
$(document).ready(function() {
    $('#berkasTable').DataTable({
        "paging": false,
        "info": false,
        "searching": false,
        "ordering": true,
        "order": [[ 1, "desc" ]],
        "columnDefs": [
            { "orderable": false, "targets": [4, 5, 6, 7, 11] } // Disable sorting for berkas and action columns
        ]
    });
});
</script>

<style>
@media print {
    .navbar, .sidebar-custom, .btn, .card-header, .welcome-banner, 
    .pagination, .alert, .modal, .dropdown, .nav, .navbar-nav,
    .btn-group, .form-control, .input-group {
        display: none !important;
    }
    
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
    }
    
    .table {
        font-size: 11px !important;
    }
    
    .table th, .table td {
        padding: 4px !important;
        border: 1px solid #000 !important;
    }
}
</style>
@endsection