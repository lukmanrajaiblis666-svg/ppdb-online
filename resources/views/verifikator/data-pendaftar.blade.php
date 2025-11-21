@extends('layouts.app')

@section('title', 'Data Pendaftar - Verifikator')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="welcome-banner">
                <h2 class="mb-2">📄 Data Pendaftar</h2>
                <p class="mb-0">Kelola dan verifikasi data pendaftar</p>
            </div>
        </div>
    </div>

    <!-- Filter & Stats -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama/no pendaftaran" value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="SUBMIT" {{ request('status') == 'SUBMIT' ? 'selected' : '' }}>Pending</option>
                                <option value="ADM_PASS" {{ request('status') == 'ADM_PASS' ? 'selected' : '' }}>Lulus</option>
                                <option value="ADM_REJECT" {{ request('status') == 'ADM_REJECT' ? 'selected' : '' }}>Ditolak</option>
                                <option value="REVISION" {{ request('status') == 'REVISION' ? 'selected' : '' }}>Revisi</option>
                            </select>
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
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('verifikator.data-pendaftar') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="{{ route('verifikator.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📋 Data Pendaftar ({{ $pendaftars->total() ?? $pendaftars->count() }})</h5>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('verifikator.cetak-pendaftar', request()->query()) }}" class="btn btn-outline-success" target="_blank">
                            🖨️ Cetak
                        </a>
                        <button class="btn btn-outline-primary" onclick="location.reload()">
                            <i class="fas fa-sync"></i> Refresh
                        </button>
                        <button class="btn btn-outline-success" onclick="bulkApprove()">
                            <i class="fas fa-check-double"></i> Bulk Approve
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" onchange="toggleAll()">
                                    </th>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Kelengkapan Berkas</th>
                                    <th>Status Pembayaran</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Verifikator</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftars as $pendaftar)
                                <tr class="{{ in_array($pendaftar->status, ['SUBMIT', 'REVISION']) ? 'table-warning' : '' }}">
                                    <td>
                                        @if(in_array($pendaftar->status, ['SUBMIT', 'REVISION']))
                                            <input type="checkbox" class="pendaftar-checkbox" value="{{ $pendaftar->id }}">
                                        @endif
                                    </td>
                                    <td><span class="badge bg-primary">{{ $pendaftar->no_pendaftaran }}</span></td>
                                    <td>
                                        <strong>{{ $pendaftar->dataSiswa->nama ?? '-' }}</strong><br>
                                        <small class="text-muted">{{ $pendaftar->user->email ?? '-' }}</small>
                                    </td>
                                    <td><span class="badge bg-info">{{ $pendaftar->jurusan->kode ?? '-' }}</span></td>
                                    <td>
                                        @php
                                            $approvedBerkas = $pendaftar->berkas->where('status', 'approved')->count();
                                            $totalBerkas = 7; // Ijazah, Rapor, KIP, KKS, Akta, KK, Pas Foto
                                            $completeness = ($approvedBerkas / $totalBerkas) * 100;
                                            $isDataComplete = $pendaftar->dataSiswa && $pendaftar->dataOrtu && $pendaftar->asalSekolah && $completeness >= 80;
                                        @endphp
                                        <div class="progress" style="height: 20px; width: 100px;">
                                            <div class="progress-bar {{ $isDataComplete ? 'bg-success' : ($completeness >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                                 style="width: {{ $completeness }}%">
                                                <small>{{ $approvedBerkas }}/{{ $totalBerkas }}</small>
                                            </div>
                                        </div>
                                        @if(!$isDataComplete)
                                            <small class="text-danger">Data belum lengkap</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $totalBiaya = 5500000;
                                            $totalBayar = $pendaftar->pembayarans()->where('status', 'VERIFIED')->sum('jumlah_bayar');
                                            $sisaBayar = $totalBiaya - $totalBayar;
                                            $isLunas = $sisaBayar <= 0;
                                        @endphp
                                        @if($isLunas)
                                            <span class="badge bg-success">💰 LUNAS</span>
                                        @elseif($totalBayar > 0)
                                            <span class="badge bg-warning">💳 CICILAN</span>
                                            <small class="d-block text-muted">Sisa: {{ number_format($sisaBayar) }}</small>
                                        @else
                                            <span class="badge bg-danger">❌ BELUM</span>
                                        @endif
                                    </td>
                                    <td><small>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</small></td>
                                    <td>
                                        @if($pendaftar->status === 'SUBMIT')
                                            <span class="badge bg-warning">⏳ Pending</span>
                                        @elseif($pendaftar->status === 'ADM_PASS')
                                            <span class="badge bg-success">✅ Lulus</span>
                                        @elseif($pendaftar->status === 'ADM_REJECT')
                                            <span class="badge bg-danger">❌ Ditolak</span>
                                        @elseif($pendaftar->status === 'REVISION')
                                            <span class="badge bg-warning">🔄 Revisi</span>
                                        @else
                                            <span class="badge bg-info">{{ $pendaftar->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pendaftar->user_verifikasi_adm)
                                            <small>{{ $pendaftar->user_verifikasi_adm }}<br>
                                            {{ $pendaftar->tgl_verifikasi_adm?->format('d/m H:i') }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <a href="{{ route('verifikator.detail', $pendaftar) }}" class="btn btn-primary btn-sm" title="Lihat Detail & Verifikasi Lengkap">
                                                <i class="fas fa-search"></i> Cek
                                            </a>
                                            @if(in_array($pendaftar->status, ['SUBMIT', 'REVISION']))
                                                @if($isDataComplete)
                                                    <button type="button" class="btn btn-success btn-sm" onclick="quickVerifikasi({{ $pendaftar->id }}, 'approve')" title="Langsung Setujui">
                                                        <i class="fas fa-check"></i> OK
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-success btn-sm" disabled title="Data belum lengkap">
                                                        <i class="fas fa-check"></i> OK
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-warning btn-sm" onclick="quickVerifikasi({{ $pendaftar->id }}, 'revision')" title="Minta Perbaikan">
                                                    <i class="fas fa-edit"></i> Revisi
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="quickVerifikasi({{ $pendaftar->id }}, 'reject')" title="Langsung Tolak">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <p>Belum ada data pendaftar</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(method_exists($pendaftars, 'links'))
                        <div class="d-flex justify-content-center mt-4">
                            {{ $pendaftars->links('custom.pagination') }}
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

<script>
function toggleAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.pendaftar-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
}

function bulkApprove() {
    const selected = Array.from(document.querySelectorAll('.pendaftar-checkbox:checked')).map(cb => cb.value);
    if (selected.length === 0) {
        alert('Pilih minimal satu pendaftar');
        return;
    }
    
    if (confirm(`Yakin ingin menyetujui ${selected.length} pendaftar?`)) {
        // Implementation for bulk approve
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/verifikator/bulk-approve';
        form.innerHTML = `
            @csrf
            <input type="hidden" name="pendaftar_ids" value="${selected.join(',')}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function quickVerifikasi(pendaftarId, action) {
    const actionText = {
        'approve': 'menyetujui',
        'reject': 'menolak', 
        'revision': 'meminta perbaikan'
    };
    
    if (confirm(`Yakin ingin ${actionText[action]} pendaftar ini?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/verifikator/verifikasi/${pendaftarId}`;
        form.innerHTML = `
            @csrf
            <input type="hidden" name="action" value="${action}">
            <input type="hidden" name="keterangan" value="Verifikasi cepat">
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
    
    const actionConfig = {
        'approve': { title: 'Lulus Administrasi', text: 'Lulus', class: 'btn btn-success' },
        'reject': { title: 'Tolak Pendaftar', text: 'Tolak', class: 'btn btn-danger' },
        'revision': { title: 'Minta Perbaikan', text: 'Revisi', class: 'btn btn-warning' }
    };
    
    const config = actionConfig[action];
    title.textContent = config.title;
    submit.textContent = config.text;
    submit.className = config.class;
    
    modal.show();
}
</script>

<style>
@media print {
    .btn, .pagination, .card-header .btn-group, .modal { display: none !important; }
    .card { border: 1px solid #000 !important; box-shadow: none !important; }
    .table { font-size: 12px; }
    .badge { border: 1px solid #000; }
    body { font-size: 12px; }
    .container-fluid { max-width: 100%; }
}
</style>
@endsection