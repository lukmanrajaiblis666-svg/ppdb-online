@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Detail Pendaftar</h2>
                <a href="{{ route('verifikator.data-pendaftar') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Info Pendaftar -->
        <div class="col-md-4">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Info Pendaftaran</h5>
                </div>
                <div class="card-body">
                    <p><strong>No. Pendaftaran:</strong> {{ $pendaftar->no_pendaftaran }}</p>
                    <p><strong>Tanggal Daftar:</strong> {{ $pendaftar->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Jurusan:</strong> {{ $pendaftar->jurusan->nama ?? '-' }}</p>
                    <p><strong>Gelombang:</strong> {{ $pendaftar->gelombang->nama ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        @if($pendaftar->status === 'SUBMIT')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($pendaftar->status === 'ADM_PASS')
                            <span class="badge bg-success">Terverifikasi</span>
                        @elseif($pendaftar->status === 'ADM_REJECT')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-info">{{ $pendaftar->status }}</span>
                        @endif
                    </p>
                    
                    @if($pendaftar->status === 'SUBMIT')
                    <div class="mt-3">
                        <button type="button" class="btn btn-success btn-sm me-2" onclick="verifikasi({{ $pendaftar->id }}, 'approve')">
                            <i class="fas fa-check"></i> Terima
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="verifikasi({{ $pendaftar->id }}, 'reject')">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Siswa -->
        <div class="col-md-8">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Data Siswa</h5>
                </div>
                <div class="card-body">
                    @if($pendaftar->dataSiswa)
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>NIK:</strong> {{ $pendaftar->dataSiswa->nik }}</p>
                            <p><strong>NISN:</strong> {{ $pendaftar->dataSiswa->nisn }}</p>
                            <p><strong>Nama:</strong> {{ $pendaftar->dataSiswa->nama }}</p>
                            <p><strong>Jenis Kelamin:</strong> {{ $pendaftar->dataSiswa->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tempat Lahir:</strong> {{ $pendaftar->dataSiswa->tmp_lahir }}</p>
                            <p><strong>Tanggal Lahir:</strong> {{ $pendaftar->dataSiswa->tgl_lahir->format('d/m/Y') }}</p>
                            <p><strong>Alamat:</strong> {{ $pendaftar->dataSiswa->alamat }}</p>
                        </div>
                    </div>
                    @else
                    <p class="text-muted">Data siswa belum lengkap</p>
                    @endif
                </div>
            </div>

            <!-- Data Orang Tua -->
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Data Orang Tua</h5>
                </div>
                <div class="card-body">
                    @if($pendaftar->dataOrtu)
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Data Ayah</h6>
                            <p><strong>Nama:</strong> {{ $pendaftar->dataOrtu->nama_ayah }}</p>
                            <p><strong>Pekerjaan:</strong> {{ $pendaftar->dataOrtu->pekerjaan_ayah }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Data Ibu</h6>
                            <p><strong>Nama:</strong> {{ $pendaftar->dataOrtu->nama_ibu }}</p>
                            <p><strong>Pekerjaan:</strong> {{ $pendaftar->dataOrtu->pekerjaan_ibu }}</p>
                        </div>
                    </div>
                    @else
                    <p class="text-muted">Data orang tua belum lengkap</p>
                    @endif
                </div>
            </div>

            <!-- Asal Sekolah -->
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>Asal Sekolah</h5>
                </div>
                <div class="card-body">
                    @if($pendaftar->asalSekolah)
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>NPSN:</strong> {{ $pendaftar->asalSekolah->npsn }}</p>
                            <p><strong>Nama Sekolah:</strong> {{ $pendaftar->asalSekolah->nama_sekolah }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Kabupaten:</strong> {{ $pendaftar->asalSekolah->kabupaten }}</p>
                            <p><strong>Nilai Rata-rata:</strong> {{ $pendaftar->asalSekolah->nilai_rata }}</p>
                        </div>
                    </div>
                    @else
                    <p class="text-muted">Data asal sekolah belum lengkap</p>
                    @endif
                </div>
            </div>

            <!-- Berkas -->
            <div class="card card-custom">
                <div class="card-header">
                    <h5>Berkas Upload</h5>
                </div>
                <div class="card-body">
                    @if($pendaftar->berkas && $pendaftar->berkas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Jenis Berkas</th>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftar->berkas as $berkas)
                                <tr>
                                    <td>{{ $berkas->jenis }}</td>
                                    <td>{{ $berkas->nama_file }}</td>
                                    <td>{{ $berkas->ukuran_kb }} KB</td>
                                    <td>
                                        <a href="{{ Storage::url($berkas->url) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted">Belum ada berkas yang diupload</p>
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