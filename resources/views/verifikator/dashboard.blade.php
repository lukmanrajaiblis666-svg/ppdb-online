@extends('layouts.app')

@section('title', 'Dashboard Verifikator')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="welcome-banner">
                <h2 class="mb-2">🔍 Dashboard Verifikator Administrasi</h2>
                <p class="mb-0">Verifikasi data & berkas pendaftar - {{ date('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="icon-circle bg-warning text-white me-2">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="text-warning mb-0">{{ $stats['pending'] ?? 0 }}</h3>
                    </div>
                    <p class="mb-0 small">Menunggu Verifikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="icon-circle bg-success text-white me-2">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 class="text-success mb-0">{{ $stats['verified'] ?? 0 }}</h3>
                    </div>
                    <p class="mb-0 small">Lulus Administrasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="icon-circle bg-danger text-white me-2">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h3 class="text-danger mb-0">{{ $stats['rejected'] ?? 0 }}</h3>
                    </div>
                    <p class="mb-0 small">Ditolak</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <div class="icon-circle bg-info text-white me-2">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <h3 class="text-info mb-0">{{ $stats['today'] ?? 0 }}</h3>
                    </div>
                    <p class="mb-0 small">Pendaftar Hari Ini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <a href="{{ route('verifikator.data-pendaftar') }}" class="btn btn-outline-primary btn-sm w-100">
                                📄 Semua Data Pendaftar
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('verifikator.data-pendaftar', ['status' => 'SUBMIT']) }}" class="btn btn-outline-warning btn-sm w-100">
                                ⏳ Pending Verifikasi
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('verifikator.pembayaran') }}" class="btn btn-outline-info btn-sm w-100">
                                💳 Verifikasi Pembayaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Verifications -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>⏳ Pendaftar Menunggu Verifikasi</h5>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('verifikator.data-pendaftar') }}" class="btn btn-primary">Lihat Semua</a>
                        <button class="btn btn-outline-secondary" onclick="location.reload()">
                            <i class="fas fa-sync"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($pendaftars->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Kelengkapan Berkas</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendaftars as $pendaftar)
                                    <tr>
                                        <td><span class="badge bg-primary">{{ $pendaftar->no_pendaftaran }}</span></td>
                                        <td>{{ $pendaftar->dataSiswa->nama ?? '-' }}</td>
                                        <td><span class="badge bg-info">{{ $pendaftar->jurusan->kode ?? '-' }}</span></td>
                                        <td><small>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</small></td>
                                        <td>
                                            @php
                                                $mandatoryBerkas = ['ijazah', 'rapor', 'akta', 'kk', 'foto']; // 5 wajib
                                                $optionalBerkas = ['kip', 'kks']; // 2 opsional
                                                $approvedMandatory = $pendaftar->berkas->whereIn('jenis_berkas', $mandatoryBerkas)->where('status', 'approved')->count();
                                                $approvedOptional = $pendaftar->berkas->whereIn('jenis_berkas', $optionalBerkas)->where('status', 'approved')->count();
                                                $totalApproved = $approvedMandatory + $approvedOptional;
                                                $completeness = ($totalApproved / 7) * 100;
                                                $isDataComplete = $pendaftar->dataSiswa && $pendaftar->dataOrtu && $pendaftar->asalSekolah && $approvedMandatory == 5;
                                            @endphp
                                            <div class="progress" style="height: 16px; width: 80px;">
                                                <div class="progress-bar {{ $approvedMandatory == 5 ? 'bg-success' : ($approvedMandatory >= 3 ? 'bg-warning' : 'bg-danger') }}" 
                                                     style="width: {{ $completeness }}%">
                                                    <small>{{ $totalApproved }}/7</small>
                                                </div>
                                            </div>
                                            @if($approvedMandatory == 5)
                                                <small class="text-success d-block">Siap verifikasi</small>
                                            @else
                                                <small class="text-danger d-block">Wajib: {{ $approvedMandatory }}/5</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pendaftar->status === 'SUBMIT')
                                                <span class="badge bg-warning">⏳ Pending</span>
                                            @elseif($pendaftar->status === 'REVISION')
                                                <span class="badge bg-warning">🔄 Revisi</span>
                                            @else
                                                <span class="badge bg-info">{{ $pendaftar->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('verifikator.detail', $pendaftar) }}" class="btn btn-primary btn-sm" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                @if(in_array($pendaftar->status, ['SUBMIT', 'REVISION']))
                                                    @if($approvedMandatory == 5 && $pendaftar->dataSiswa && $pendaftar->dataOrtu && $pendaftar->asalSekolah)
                                                        <button type="button" class="btn btn-success btn-sm" onclick="quickVerifikasi({{ $pendaftar->id }}, 'approve')" title="Setujui Langsung">
                                                            <i class="fas fa-check"></i> Lulus
                                                        </button>
                                                    @else
                                                        <button type="button" class="btn btn-success btn-sm" disabled title="Data belum lengkap">
                                                            <i class="fas fa-check"></i> Lulus
                                                        </button>
                                                    @endif
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="quickVerifikasi({{ $pendaftar->id }}, 'reject')" title="Tolak Langsung">
                                                        <i class="fas fa-times"></i> Tolak
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-check fa-3x text-success mb-3"></i>
                            <h5 class="text-success">Semua Terverifikasi!</h5>
                            <p class="text-muted">Tidak ada pendaftar yang menunggu verifikasi saat ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="verifikasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="verifikasiForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="verifikasiTitle">Verifikasi Pendaftar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" id="verifikasiAction">
                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Catatan verifikasi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" id="verifikasiSubmit">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.progress {
    font-size: 10px;
}
</style>

<script>
function quickVerifikasi(pendaftarId, action) {
    if (confirm(`Yakin ingin ${action === 'approve' ? 'menyetujui' : 'menolak'} pendaftar ini?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/verifikator/verifikasi/${pendaftarId}`;
        form.innerHTML = `
            @csrf
            <input type="hidden" name="action" value="${action}">
            <input type="hidden" name="keterangan" value="Verifikasi cepat dari dashboard">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function verifikasi(pendaftarId, action) {
    const modal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
    const form = document.getElementById('verifikasiForm');
    const title = document.getElementById('verifikasiTitle');
    const submit = document.getElementById('verifikasiSubmit');
    const actionInput = document.getElementById('verifikasiAction');
    
    form.action = `/verifikator/verifikasi/${pendaftarId}`;
    actionInput.value = action;
    
    if (action === 'approve') {
        title.textContent = 'Lulus Administrasi';
        submit.textContent = 'Lulus';
        submit.className = 'btn btn-success';
    } else {
        title.textContent = 'Tolak Pendaftar';
        submit.textContent = 'Tolak';
        submit.className = 'btn btn-danger';
    }
    
    modal.show();
}

// Auto refresh every 2 minutes
setInterval(() => {
    if (document.visibilityState === 'visible') {
        location.reload();
    }
}, 120000);
</script>
@endsection