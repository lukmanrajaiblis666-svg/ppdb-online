@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Data Pendaftar</h2>
                <a href="{{ route('verifikator.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Semua Data Pendaftar</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Gelombang</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftars as $pendaftar)
                                <tr>
                                    <td>{{ $pendaftar->no_pendaftaran }}</td>
                                    <td>{{ $pendaftar->dataSiswa->nama ?? '-' }}</td>
                                    <td>{{ $pendaftar->jurusan->nama ?? '-' }}</td>
                                    <td>{{ $pendaftar->gelombang->nama ?? '-' }}</td>
                                    <td>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($pendaftar->status === 'SUBMIT')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($pendaftar->status === 'ADM_PASS')
                                            <span class="badge bg-success">Terverifikasi</span>
                                        @elseif($pendaftar->status === 'ADM_REJECT')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-info">{{ $pendaftar->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('verifikator.detail', $pendaftar) }}" class="btn btn-info btn-sm">Detail</a>
                                            @if($pendaftar->status === 'SUBMIT')
                                                <button type="button" class="btn btn-success btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'approve')">Terima</button>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'reject')">Tolak</button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <p class="text-muted">Belum ada data pendaftar</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(method_exists($pendaftars, 'links'))
                        {{ $pendaftars->links() }}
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