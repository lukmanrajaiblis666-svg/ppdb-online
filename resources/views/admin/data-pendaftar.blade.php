@extends('layouts.app')

@section('title', 'Data Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">👥 Data Pendaftar</h2>
            <p class="mb-0">Kelola dan verifikasi data pendaftar PPDB {{ date('Y') }}</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">📋 Daftar Pendaftar</h5>
                <div class="d-flex gap-2">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama/no pendaftaran..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-sm btn-primary ms-2">🔍</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                @if(isset($pendaftars) && $pendaftars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama Siswa</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftars as $pendaftar)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $pendaftar->no_pendaftaran ?? 'N/A' }}</strong>
                                    </td>
                                    <td>
                                        @if($pendaftar->dataSiswa)
                                            <div>
                                                <strong>{{ $pendaftar->dataSiswa->nama }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $pendaftar->user ? $pendaftar->user->email : 'N/A' }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Data belum lengkap</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pendaftar->jurusan)
                                            <span class="badge badge-custom">{{ $pendaftar->jurusan->kode }}</span>
                                            <br>
                                            <small class="text-muted">{{ $pendaftar->jurusan->nama }}</small>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'SUBMIT' => 'bg-warning',
                                                'ADM_PASS' => 'bg-success',
                                                'ADM_REJECT' => 'bg-danger',
                                                'PAID' => 'bg-info',
                                            ][$pendaftar->status] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $pendaftar->getStatusTextAttribute() }}</span>
                                    </td>
                                    <td>
                                        {{ $pendaftar->created_at ? $pendaftar->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-xs btn-outline-primary" onclick="showDetail({{ $pendaftar->id }})" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;">👁️</button>
                                            @if($pendaftar->status == 'SUBMIT')
                                                <button class="btn btn-xs btn-outline-success" onclick="verifikasi({{ $pendaftar->id }}, 'approve')" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;">✅</button>
                                                <button class="btn btn-xs btn-outline-danger" onclick="verifikasi({{ $pendaftar->id }}, 'reject')" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;">❌</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada data pendaftar</p>
                    </div>
                @endif
                
                @if(isset($pendaftars) && method_exists($pendaftars, 'links'))
                <div class="d-flex justify-content-center mt-4">
                    {{ $pendaftars->appends(request()->query())->links('custom.pagination') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pendaftar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">
                    <div class="spinner-border" role="status"></div>
                    <p>Memuat data...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verifikasi Modal -->
<div class="modal fade" id="verifikasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verifikasiTitle">Verifikasi Pendaftar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="verifikasiForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="action" id="verifikasiAction">
                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan..."></textarea>
                    </div>
                    <div class="alert alert-info" id="verifikasiInfo"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" id="verifikasiBtn">Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
    
    const detailContent = document.getElementById('detailContent');
    detailContent.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div><p>Memuat data...</p></div>';
    
    fetch(`/admin/detail-pendaftar/${id}`)
        .then(response => response.text())
        .then(html => {
            detailContent.innerHTML = html;
        })
        .catch(error => {
            detailContent.innerHTML = '<div class="alert alert-danger">Gagal memuat data</div>';
        });
}

function verifikasi(id, action) {
    const isApprove = action === 'approve';
    
    document.getElementById('verifikasiTitle').textContent = isApprove ? 'Terima Pendaftar' : 'Tolak Pendaftar';
    document.getElementById('verifikasiAction').value = action;
    document.getElementById('verifikasiInfo').textContent = isApprove ? 'Pendaftar akan diterima dan dapat melanjutkan ke tahap pembayaran.' : 'Pendaftar akan ditolak dan tidak dapat melanjutkan.';
    
    const btn = document.getElementById('verifikasiBtn');
    btn.className = 'btn ' + (isApprove ? 'btn-success' : 'btn-danger');
    btn.textContent = isApprove ? 'Terima' : 'Tolak';
    
    document.getElementById('verifikasiForm').action = `/admin/verifikasi-adm/${id}`;
    
    const modal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
    modal.show();
}
</script>
@endpush