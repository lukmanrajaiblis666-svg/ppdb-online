@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>💰 Konfirmasi Pembayaran</h2>
                    <p class="text-muted mb-0">Verifikasi pembayaran calon siswa (DP, Cicilan, atau Lunas)</p>
                </div>
                <div>
                    <a href="{{ route('verifikator.cetak-pembayaran') }}" class="btn btn-success me-2" target="_blank">
                        🖨️ Cetak Data
                    </a>
                    <a href="{{ route('verifikator.dashboard') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-custom stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span style="font-size: 2rem;">⏳</span>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Konfirmasi</h6>
                            <h4 class="mb-0 text-warning">{{ $pembayarans->total() ?? $pembayarans->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-custom stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span style="font-size: 2rem;">💰</span>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Nominal</h6>
                            <h6 class="mb-0 text-success">Rp {{ number_format($pembayarans->sum('jumlah_bayar') ?? 0) }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="text-muted mb-2">📝 Panduan Konfirmasi</h6>
                    <small class="text-muted">
                        • Periksa bukti transfer dengan teliti<br>
                        • Pastikan nominal sesuai dengan yang diklaim<br>
                        • Konfirmasi jika pembayaran valid, tolak jika tidak sesuai
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">⏳ Pembayaran Menunggu Konfirmasi</h5>
                </div>
                <div class="card-body">
                    @if($pembayarans && $pembayarans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No. Pendaftaran</th>
                                        <th>Nama</th>
                                        <th>Jenis Pembayaran</th>
                                        <th>Jumlah</th>
                                        <th>Bank Tujuan</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Bukti Transfer</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pembayarans as $pembayaran)
                                    <tr class="align-middle">
                                        <td>
                                            <strong>{{ $pembayaran->pendaftar->no_pendaftaran ?? 'N/A' }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $pembayaran->pendaftar->dataSiswa->nama ?? 'Nama tidak tersedia' }}</strong><br>
                                                <small class="text-muted">{{ $pembayaran->pendaftar->jurusan->nama ?? 'Jurusan tidak tersedia' }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($pembayaran->jenis_pembayaran === 'DP')
                                                <span class="badge bg-warning text-dark">{{ $pembayaran->jenis_pembayaran }}</span>
                                            @elseif($pembayaran->jenis_pembayaran === 'LUNAS')
                                                <span class="badge bg-success">{{ $pembayaran->jenis_pembayaran }}</span>
                                            @else
                                                <span class="badge bg-info">{{ $pembayaran->jenis_pembayaran }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong class="text-success">Rp {{ number_format($pembayaran->jumlah_bayar) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $pembayaran->bank_tujuan ?? 'N/A' }}</span>
                                        </td>
                                        <td>{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($pembayaran->bukti_transfer)
                                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="showBukti('{{ $pembayaran->bukti_transfer }}', '{{ $pembayaran->pendaftar->no_pendaftaran }}')">
                                                    🖼️ Lihat Bukti
                                                </button>
                                            @else
                                                <span class="text-muted">Tidak ada bukti</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-xs btn-outline-success" onclick="verifikasiBayar({{ $pembayaran->id }}, 'approve')" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;" title="Konfirmasi Pembayaran">
                                                    ✅
                                                </button>
                                                <button type="button" class="btn btn-xs btn-outline-danger" onclick="verifikasiBayar({{ $pembayaran->id }}, 'reject')" style="font-size: 0.7rem; padding: 0.2rem 0.4rem;" title="Tolak Pembayaran">
                                                    ❌
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if($pembayarans && method_exists($pembayarans, 'links'))
                            <div class="d-flex justify-content-center mt-4">
                                {{ $pembayarans->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <span style="font-size: 4rem;">💰</span>
                            <h5 class="mt-3 text-muted">Tidak ada pembayaran yang menunggu konfirmasi</h5>
                            <p class="text-muted">Semua pembayaran sudah diproses atau belum ada yang masuk</p>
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
                    <h5 class="modal-title" id="verifikasiBayarTitle">Konfirmasi Pembayaran</h5>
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

<!-- Modal Bukti Transfer -->
<div class="modal fade" id="buktiModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buktiTitle">Bukti Transfer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="buktiImage" src="" alt="Bukti Transfer" class="img-fluid" style="max-height: 500px;">
                <div id="buktiError" class="alert alert-warning" style="display: none;">
                    <strong>Gambar tidak dapat ditampilkan</strong><br>
                    <small>File mungkin tidak ada atau format tidak didukung</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a id="buktiDownload" href="" target="_blank" class="btn btn-primary">Download</a>
            </div>
        </div>
    </div>
</div>

<script>
function showBukti(fileName, noPendaftaran) {
    const modal = new bootstrap.Modal(document.getElementById('buktiModal'));
    const title = document.getElementById('buktiTitle');
    const image = document.getElementById('buktiImage');
    const error = document.getElementById('buktiError');
    const download = document.getElementById('buktiDownload');
    
    title.textContent = 'Bukti Transfer - ' + noPendaftaran;
    
    // Extract filename from path like 'pembayaran/filename'
    const actualFileName = fileName.includes('/') ? fileName.split('/').pop() : fileName;
    const imagePath = '/verifikator/bukti/' + actualFileName;
    
    image.src = imagePath;
    image.style.display = 'block';
    error.style.display = 'none';
    download.href = imagePath;
    
    // Handle image load error
    image.onerror = function() {
        image.style.display = 'none';
        error.style.display = 'block';
        error.innerHTML = '<strong>Gambar tidak ditemukan</strong><br><small>File: ' + fileName + '</small>';
    };
    
    modal.show();
}
function verifikasiBayar(pembayaranId, action) {
    const modal = new bootstrap.Modal(document.getElementById('verifikasiBayarModal'));
    const form = document.getElementById('verifikasiBayarForm');
    const title = document.getElementById('verifikasiBayarTitle');
    const submit = document.getElementById('verifikasiBayarSubmit');
    const actionInput = document.getElementById('verifikasiBayarAction');
    
    form.action = `/verifikator/verifikasi-bayar/${pembayaranId}`;
    actionInput.value = action;
    
    if (action === 'approve') {
        title.textContent = '✅ Konfirmasi Pembayaran';
        submit.textContent = 'Konfirmasi Pembayaran';
        submit.className = 'btn btn-success';
    } else {
        title.textContent = '❌ Tolak Pembayaran';
        submit.textContent = 'Tolak Pembayaran';
        submit.className = 'btn btn-danger';
    }
    
    modal.show();
}
</script>

<style>
@media print {
    .btn, .pagination, .modal { display: none !important; }
    .card { border: 1px solid #000 !important; box-shadow: none !important; }
    .table { font-size: 12px; }
    .badge { border: 1px solid #000; }
    body { font-size: 12px; }
    .container-fluid { max-width: 100%; }
    .stat-card { page-break-inside: avoid; }
}
</style>
@endsection