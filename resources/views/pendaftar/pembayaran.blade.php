@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Pembayaran</h2>
                <a href="{{ route('pendaftar.dashboard') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <!-- Info Pendaftar -->
        <div class="col-md-4">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Info Pendaftar</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> {{ $pendaftar->dataSiswa->nama ?? '-' }}</p>
                    <p><strong>No. Pendaftaran:</strong> {{ $pendaftar->no_pendaftaran }}</p>
                    <p><strong>Jurusan:</strong> {{ $pendaftar->jurusan->nama ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-success">{{ $pendaftar->status }}</span>
                    </p>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Rincian Biaya</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span>Biaya Pendaftaran:</span>
                        <strong>Rp {{ number_format($totalBiaya) }}</strong>
                    </div>
                    <hr>
                    <div class="alert alert-info">
                        <small>
                            <strong>Opsi Pembayaran:</strong><br>
                            • DP: Minimal Rp 100.000<br>
                            • Cicil: Sesuai kemampuan<br>
                            • Lunas: Rp {{ number_format($totalBiaya) }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="col-md-8">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Form Pembayaran</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('pendaftar.bayar') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jenis Pembayaran</label>
                                    <select name="jenis_pembayaran" class="form-select" required onchange="updateJumlahBayar()">
                                        <option value="">Pilih Jenis Pembayaran</option>
                                        <option value="DP">DP (Down Payment)</option>
                                        <option value="CICIL">Cicilan</option>
                                        <option value="LUNAS">Bayar Lunas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jumlah Bayar</label>
                                    <input type="number" name="jumlah_bayar" class="form-control" id="jumlahBayar" required min="1">
                                    <small class="text-muted" id="infoJumlah"></small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="text-muted">Format: JPG, PNG, PDF. Maksimal 2MB</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom">Submit Pembayaran</button>
                    </form>
                </div>
            </div>

            <!-- Riwayat Pembayaran -->
            @if($pembayaran->count() > 0)
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Riwayat Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayaran as $bayar)
                                <tr>
                                    <td>{{ $bayar->tanggal_bayar->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $bayar->jenis_pembayaran }}</span>
                                    </td>
                                    <td>Rp {{ number_format($bayar->jumlah_bayar) }}</td>
                                    <td>
                                        @if($bayar->status === 'PENDING')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($bayar->status === 'VERIFIED')
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ Storage::url($bayar->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            Lihat Bukti
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function updateJumlahBayar() {
    const jenis = document.querySelector('select[name="jenis_pembayaran"]').value;
    const jumlahInput = document.getElementById('jumlahBayar');
    const infoJumlah = document.getElementById('infoJumlah');
    const totalBiaya = {{ $totalBiaya }};
    
    if (jenis === 'DP') {
        jumlahInput.min = 100000;
        jumlahInput.value = 100000;
        infoJumlah.textContent = 'Minimal Rp 100.000';
    } else if (jenis === 'LUNAS') {
        jumlahInput.min = totalBiaya;
        jumlahInput.value = totalBiaya;
        infoJumlah.textContent = 'Bayar penuh Rp ' + totalBiaya.toLocaleString();
    } else if (jenis === 'CICIL') {
        jumlahInput.min = 50000;
        jumlahInput.value = '';
        infoJumlah.textContent = 'Minimal Rp 50.000';
    }
}
</script>
@endsection