@extends('layouts.app')

@section('title', 'Keputusan Penerimaan')

@section('content')
<div class="welcome-banner">
    <h2 class="mb-0">✅ Keputusan Penerimaan Siswa</h2>
    <p class="mb-0">Tentukan status penerimaan dan kirim notifikasi email</p>
</div>

<div class="card card-custom">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">📋 Daftar Pendaftar Siap Diputuskan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Status Berkas</th>
                        <th>Status Pembayaran</th>
                        <th>Status Penerimaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftars as $index => $pendaftar)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pendaftar->dataSiswa->nama ?? $pendaftar->user->name ?? '-' }}</td>
                        <td>{{ $pendaftar->user->email }}</td>
                        <td>{{ $pendaftar->jurusan->nama ?? '-' }}</td>
                        <td>
                            @if($pendaftar->status == 'ADM_PASS')
                                <span class="badge bg-success">✅ Terverifikasi</span>
                            @elseif($pendaftar->status == 'ADM_REJECT')
                                <span class="badge bg-danger">❌ Ditolak</span>
                            @else
                                <span class="badge bg-warning">⏳ Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($pendaftar->status == 'PAID')
                                <span class="badge bg-success">💰 Lunas</span>
                            @else
                                <span class="badge bg-danger">❌ Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            @if($pendaftar->status_penerimaan == 'diterima')
                                <span class="badge bg-success">✅ Diterima</span>
                            @elseif($pendaftar->status_penerimaan == 'ditolak')
                                <span class="badge bg-danger">❌ Ditolak</span>
                            @else
                                <span class="badge bg-secondary">⏳ Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($pendaftar->status == 'PAID')
                                @if($pendaftar->status_penerimaan == 'diterima' || $pendaftar->status_penerimaan == 'ditolak')
                                    <button class="btn btn-warning btn-sm" onclick="updateStatus({{ $pendaftar->id }}, 'menunggu')">
                                        🔄 Reset
                                    </button>
                                @else
                                    <button class="btn btn-success btn-sm" onclick="updateStatus({{ $pendaftar->id }}, 'diterima')">
                                        ✅ Terima
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="updateStatus({{ $pendaftar->id }}, 'ditolak')">
                                        ❌ Tolak
                                    </button>
                                @endif
                            @else
                                <span class="text-muted">Belum memenuhi syarat</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data pendaftar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Keputusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="confirmText"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmBtn">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentPendaftarId = null;
let currentStatus = null;

function updateStatus(pendaftarId, status) {
    currentPendaftarId = pendaftarId;
    currentStatus = status;
    
    let text = '';
    if (status === 'diterima') {
        text = 'Apakah Anda yakin ingin MENERIMA pendaftar ini? Email pemberitahuan akan dikirim.';
    } else if (status === 'ditolak') {
        text = 'Apakah Anda yakin ingin MENOLAK pendaftar ini? Email pemberitahuan akan dikirim.';
    } else {
        text = 'Apakah Anda yakin ingin mereset status penerimaan?';
    }
    
    document.getElementById('confirmText').textContent = text;
    new bootstrap.Modal(document.getElementById('confirmModal')).show();
}

document.getElementById('confirmBtn').addEventListener('click', function() {
    if (currentPendaftarId && currentStatus) {
        // Kirim request AJAX
        fetch(`/admin/keputusan-penerimaan/${currentPendaftarId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: currentStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Terjadi kesalahan: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan sistem');
        });
        
        bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();
    }
});
</script>
@endsection