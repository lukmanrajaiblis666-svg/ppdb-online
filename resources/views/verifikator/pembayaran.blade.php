@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Verifikasi Pembayaran</h2>
                <a href="{{ route('verifikator.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Pembayaran Menunggu Verifikasi</h5>
                </div>
                <div class="card-body">
                    @if($pembayarans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama</th>
                                        <th>Jenis Pembayaran</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Bukti Transfer</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pembayarans as $pembayaran)
                                    <tr>
                                        <td>{{ $pembayaran->pendaftar->no_pendaftaran }}</td>
                                        <td>{{ $pembayaran->pendaftar->dataSiswa->nama ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $pembayaran->jenis_pembayaran }}</span>
                                        </td>
                                        <td>Rp {{ number_format($pembayaran->jumlah_bayar) }}</td>
                                        <td>{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ Storage::url($pembayaran->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                Lihat Bukti
                                            </a>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-success btn-sm" onclick="verifikasiBayar({{ $pembayaran->id }}, 'approve')">
                                                    Terima
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="verifikasiBayar({{ $pembayaran->id }}, 'reject')">
                                                    Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if(method_exists($pembayarans, 'links'))
                            {{ $pembayarans->links() }}
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada pembayaran yang menunggu verifikasi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Verifikasi Pembayaran -->
<div class="modal fade" id="verifikasiBayarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="verifikasiBayarForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="verifikasiBayarTitle">Verifikasi Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" id="verifikasiBayarAction">
                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Catatan verifikasi pembayaran..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" id="verifikasiBayarSubmit">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function verifikasiBayar(pembayaranId, action) {
    const modal = new bootstrap.Modal(document.getElementById('verifikasiBayarModal'));
    const form = document.getElementById('verifikasiBayarForm');
    const title = document.getElementById('verifikasiBayarTitle');
    const submit = document.getElementById('verifikasiBayarSubmit');
    const actionInput = document.getElementById('verifikasiBayarAction');
    
    form.action = `/verifikator/verifikasi-bayar/${pembayaranId}`;
    actionInput.value = action;
    
    if (action === 'approve') {
        title.textContent = 'Terima Pembayaran';
        submit.textContent = 'Terima';
        submit.className = 'btn btn-success';
    } else {
        title.textContent = 'Tolak Pembayaran';
        submit.textContent = 'Tolak';
        submit.className = 'btn btn-danger';
    }
    
    modal.show();
}
</script>
@endsection