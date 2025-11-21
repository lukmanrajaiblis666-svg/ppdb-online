@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">💰 Verifikasi Pembayaran</h2>
            <p class="mb-0">Validasi bukti bayar atau auto-sync - Set Terbayar/Reject dengan alasan</p>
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
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                            <option value="VERIFIED" {{ request('status') == 'VERIFIED' ? 'selected' : '' }}>Verified</option>
                            <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('keuangan.verifikasi-pembayaran') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-success btn-sm" onclick="autoSync()">
                            <i class="fas fa-sync"></i> Auto Sync
                        </button>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('keuangan.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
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
                <h5 class="card-title mb-0">📋 Data Pembayaran ({{ $pembayarans->total() ?? $pembayarans->count() }})</h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" onclick="location.reload()">
                        <i class="fas fa-sync"></i> Refresh
                    </button>
                    <button class="btn btn-outline-success" onclick="bulkVerify()">
                        <i class="fas fa-check-double"></i> Bulk Verify
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($pembayarans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll" onchange="toggleAll()"></th>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Bank</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Bukti</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayarans as $pembayaran)
                                <tr class="{{ $pembayaran->status == 'PENDING' ? 'table-warning' : ($pembayaran->status == 'VERIFIED' ? 'table-success' : 'table-danger') }}">
                                    <td>
                                        @if($pembayaran->status == 'PENDING')
                                            <input type="checkbox" class="pembayaran-checkbox" value="{{ $pembayaran->id }}">
                                        @endif
                                    </td>
                                    <td><span class="badge bg-primary">{{ $pembayaran->pendaftar->no_pendaftaran }}</span></td>
                                    <td>
                                        <strong>{{ $pembayaran->pendaftar->dataSiswa->nama ?? $pembayaran->pendaftar->user->name }}</strong><br>
                                        <small class="text-muted">{{ $pembayaran->pendaftar->user->email }}</small>
                                    </td>
                                    <td><span class="badge bg-info">{{ $pembayaran->pendaftar->jurusan->kode ?? 'N/A' }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $pembayaran->jenis_pembayaran }}</span></td>
                                    <td>
                                        <strong>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</strong>
                                        @if($pembayaran->sisa_bayar > 0)
                                            <br><small class="text-danger">Sisa: Rp {{ number_format($pembayaran->sisa_bayar, 0, ',', '.') }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $pembayaran->bank_tujuan ?? 'N/A' }}</span></td>
                                    <td><small>{{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</small></td>
                                    <td>
                                        @if($pembayaran->status == 'PENDING')
                                            <span class="badge bg-warning">⏳ Pending</span>
                                        @elseif($pembayaran->status == 'VERIFIED')
                                            <span class="badge bg-success">✅ Verified</span>
                                        @else
                                            <span class="badge bg-danger">❌ Rejected</span>
                                        @endif
                                        @if($pembayaran->verified_by)
                                            <br><small class="text-muted">{{ $pembayaran->verified_by }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pembayaran->bukti_transfer)
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="showBukti('{{ $pembayaran->bukti_transfer }}', '{{ $pembayaran->pendaftar->no_pendaftaran }}')">
                                                <i class="fas fa-eye"></i> Bukti
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pembayaran->status == 'PENDING')
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-success" onclick="verifikasi({{ $pembayaran->id }}, 'VERIFIED')" title="Verifikasi">
                                                    <i class="fas fa-check"></i> OK
                                                </button>
                                                <button type="button" class="btn btn-danger" onclick="showRejectModal({{ $pembayaran->id }})" title="Reject">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </div>
                                        @else
                                            <small class="text-muted">{{ $pembayaran->status }}</small>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-money-check-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada data pembayaran</p>
                    </div>
                @endif
                
                @if(method_exists($pembayarans, 'links'))
                    <div class="d-flex justify-content-center mt-4">
                        {{ $pembayarans->links('custom.pagination') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">❌ Reject Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="status" value="REJECTED">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea name="alasan" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">❌ Reject</button>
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
function toggleAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.pembayaran-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
}

function bulkVerify() {
    const selected = Array.from(document.querySelectorAll('.pembayaran-checkbox:checked')).map(cb => cb.value);
    if (selected.length === 0) {
        alert('Pilih minimal satu pembayaran');
        return;
    }
    
    if (confirm(`Yakin ingin memverifikasi ${selected.length} pembayaran?`)) {
        selected.forEach(id => {
            verifikasi(id, 'VERIFIED', false);
        });
        setTimeout(() => location.reload(), 1000);
    }
}

function autoSync() {
    if (confirm('Auto sync pembayaran dari sistem bank?')) {
        alert('Fitur auto sync akan diimplementasikan dengan API bank');
    }
}

function showBukti(fileName, noPendaftaran) {
    const modal = new bootstrap.Modal(document.getElementById('buktiModal'));
    const title = document.getElementById('buktiTitle');
    const image = document.getElementById('buktiImage');
    const error = document.getElementById('buktiError');
    const download = document.getElementById('buktiDownload');
    
    title.textContent = 'Bukti Transfer - ' + noPendaftaran;
    
    const actualFileName = fileName.includes('/') ? fileName.split('/').pop() : fileName;
    const imagePath = '/keuangan/bukti/' + actualFileName;
    
    image.src = imagePath;
    image.style.display = 'block';
    error.style.display = 'none';
    download.href = imagePath;
    
    image.onerror = function() {
        image.style.display = 'none';
        error.style.display = 'block';
        error.innerHTML = '<strong>Gambar tidak ditemukan</strong><br><small>File: ' + fileName + '</small>';
    };
    
    modal.show();
}

function verifikasi(id, status, showConfirm = true) {
    if (!showConfirm || confirm('Verifikasi pembayaran ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/keuangan/update-pembayaran/${id}`;
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        
        form.appendChild(csrf);
        form.appendChild(statusInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function showRejectModal(id) {
    document.getElementById('rejectForm').action = `/keuangan/update-pembayaran/${id}`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endsection