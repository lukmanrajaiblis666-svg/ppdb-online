@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard Verifikator</h2>
                <span class="badge bg-info">{{ auth()->user()->role }}</span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $stats['pending'] ?? 0 }}</h3>
                    <p class="mb-0">Pending Verifikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $stats['verified'] ?? 0 }}</h3>
                    <p class="mb-0">Terverifikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-danger">{{ $stats['rejected'] ?? 0 }}</h3>
                    <p class="mb-0">Ditolak</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $stats['today'] ?? 0 }}</h3>
                    <p class="mb-0">Hari Ini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Verifications -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Pendaftar Menunggu Verifikasi</h5>
                    <a href="{{ route('verifikator.data-pendaftar') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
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
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendaftars as $pendaftar)
                                    <tr>
                                        <td>{{ $pendaftar->no_pendaftaran }}</td>
                                        <td>{{ $pendaftar->dataSiswa->nama ?? '-' }}</td>
                                        <td>{{ $pendaftar->jurusan->nama ?? '-' }}</td>
                                        <td>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-warning">{{ $pendaftar->status }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('verifikator.detail', $pendaftar) }}" class="btn btn-info btn-sm">Detail</a>
                                                <button type="button" class="btn btn-success btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'approve')">Terima</button>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'reject')">Tolak</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada pendaftar yang menunggu verifikasi</p>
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
function verifikasi(pendaftarId, action) {
    const modal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
    const form = document.getElementById('verifikasiForm');
    const title = document.getElementById('verifikasiTitle');
    const submit = document.getElementById('verifikasiSubmit');
    const actionInput = document.getElementById('verifikasiAction');
    
    form.action = `/verifikator/verifikasi/${pendaftarId}`;
    actionInput.value = action;
    
    if (action === 'approve') {
        title.textContent = 'Terima Pendaftar';
        submit.textContent = 'Terima';
        submit.className = 'btn btn-success';
    } else {
        title.textContent = 'Tolak Pendaftar';
        submit.textContent = 'Tolak';
        submit.className = 'btn btn-danger';
    }
    
    modal.show();
}
</script>
@endsection