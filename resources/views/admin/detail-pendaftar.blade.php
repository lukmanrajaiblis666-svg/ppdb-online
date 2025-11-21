<div class="row">
    <div class="col-md-6">
        <h6 class="fw-bold text-primary">📋 Data Pendaftaran</h6>
        <table class="table table-sm">
            <tr><td><strong>No. Pendaftaran:</strong></td><td>{{ $pendaftar->no_pendaftaran }}</td></tr>
            <tr><td><strong>Tanggal Daftar:</strong></td><td>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</td></tr>
            <tr><td><strong>Jurusan:</strong></td><td>{{ $pendaftar->jurusan->kode ?? 'N/A' }} - {{ $pendaftar->jurusan->nama ?? 'N/A' }}</td></tr>
            <tr><td><strong>Gelombang:</strong></td><td>{{ $pendaftar->gelombang->nama ?? 'N/A' }}</td></tr>
            <tr><td><strong>Status:</strong></td><td>
                @php
                    $statusClass = [
                        'SUBMIT' => 'bg-warning',
                        'ADM_PASS' => 'bg-success', 
                        'ADM_REJECT' => 'bg-danger',
                        'PAID' => 'bg-info',
                    ][$pendaftar->status] ?? 'bg-secondary';
                @endphp
                <span class="badge {{ $statusClass }}">{{ $pendaftar->status }}</span>
            </td></tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6 class="fw-bold text-primary">👤 Data Siswa</h6>
        @if($pendaftar->dataSiswa)
        <table class="table table-sm">
            <tr><td><strong>Nama:</strong></td><td>{{ $pendaftar->dataSiswa->nama }}</td></tr>
            <tr><td><strong>NISN:</strong></td><td>{{ $pendaftar->dataSiswa->nisn }}</td></tr>
            <tr><td><strong>NIK:</strong></td><td>{{ $pendaftar->dataSiswa->nik }}</td></tr>
            <tr><td><strong>Tempat, Tgl Lahir:</strong></td><td>{{ $pendaftar->dataSiswa->tmp_lahir }}, {{ $pendaftar->dataSiswa->tgl_lahir }}</td></tr>
            <tr><td><strong>Jenis Kelamin:</strong></td><td>{{ $pendaftar->dataSiswa->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><td><strong>Alamat:</strong></td><td>{{ $pendaftar->dataSiswa->alamat }}</td></tr>
        </table>
        @else
        <p class="text-muted">Data siswa belum dilengkapi</p>
        @endif
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <h6 class="fw-bold text-primary">👨‍👩‍👧‍👦 Data Orang Tua</h6>
        @if($pendaftar->dataOrtu)
        <table class="table table-sm">
            <tr><td><strong>Nama Ayah:</strong></td><td>{{ $pendaftar->dataOrtu->nama_ayah }}</td></tr>
            <tr><td><strong>Pekerjaan Ayah:</strong></td><td>{{ $pendaftar->dataOrtu->pekerjaan_ayah }}</td></tr>
            <tr><td><strong>HP Ayah:</strong></td><td>{{ $pendaftar->dataOrtu->hp_ayah }}</td></tr>
            <tr><td><strong>Nama Ibu:</strong></td><td>{{ $pendaftar->dataOrtu->nama_ibu }}</td></tr>
            <tr><td><strong>Pekerjaan Ibu:</strong></td><td>{{ $pendaftar->dataOrtu->pekerjaan_ibu }}</td></tr>
            <tr><td><strong>HP Ibu:</strong></td><td>{{ $pendaftar->dataOrtu->hp_ibu }}</td></tr>
        </table>
        @else
        <p class="text-muted">Data orang tua belum dilengkapi</p>
        @endif
    </div>
    <div class="col-md-6">
        <h6 class="fw-bold text-primary">🏫 Asal Sekolah</h6>
        @if($pendaftar->asalSekolah)
        <table class="table table-sm">
            <tr><td><strong>NPSN:</strong></td><td>{{ $pendaftar->asalSekolah->npsn }}</td></tr>
            <tr><td><strong>Nama Sekolah:</strong></td><td>{{ $pendaftar->asalSekolah->nama_sekolah }}</td></tr>
            <tr><td><strong>Kabupaten:</strong></td><td>{{ $pendaftar->asalSekolah->kabupaten }}</td></tr>
            <tr><td><strong>Nilai Rata-rata:</strong></td><td>{{ number_format($pendaftar->asalSekolah->nilai_rata, 2) }}</td></tr>
        </table>
        @else
        <p class="text-muted">Data asal sekolah belum dilengkapi</p>
        @endif
    </div>
</div>

