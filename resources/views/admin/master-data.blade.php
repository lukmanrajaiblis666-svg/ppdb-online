@extends('layouts.app')

@section('title', 'Master Data')

<style>
.btn-xs {
    padding: 0.1rem 0.2rem;
    font-size: 0.6rem;
    line-height: 1;
    border-radius: 0.15rem;
    min-width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-group-xs > .btn {
    padding: 0.1rem 0.2rem;
    font-size: 0.6rem;
    line-height: 1;
    border-radius: 0.15rem;
    min-width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
</style>

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">⚙️ Master Data</h2>
            <p class="mb-0">Kelola jurusan, kuota, gelombang, biaya daftar, syarat berkas, wilayah/kodepos</p>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body p-2">
                <ul class="nav nav-pills nav-fill" id="masterDataTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="jurusan-tab" data-bs-toggle="pill" data-bs-target="#jurusan" type="button">
                            🎯 Jurusan & Kuota
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="gelombang-tab" data-bs-toggle="pill" data-bs-target="#gelombang" type="button">
                            📅 Gelombang & Biaya
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="berkas-tab" data-bs-toggle="pill" data-bs-target="#berkas" type="button">
                            📋 Syarat Berkas
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="wilayah-tab" data-bs-toggle="pill" data-bs-target="#wilayah" type="button">
                            🗺️ Wilayah & Kodepos
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="tab-content" id="masterDataTabsContent">
    <!-- Jurusan Tab -->
    <div class="tab-pane fade show active" id="jurusan" role="tabpanel">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-custom">
                    <div class="card-header">
                        <h5>➕ Tambah Jurusan</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.store-jurusan') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Kode Jurusan</label>
                                <input type="text" name="kode" class="form-control" required maxlength="10">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Jurusan</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kuota</label>
                                <input type="number" name="kuota" class="form-control" required min="1">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card card-custom">
                    <div class="card-header">
                        <h5>📋 Daftar Jurusan</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Jurusan</th>
                                        <th>Kuota</th>
                                        <th>Pendaftar</th>
                                        <th>Sisa</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\Jurusan::withCount('pendaftars')->get() as $jurusan)
                                    <tr>
                                        <td><span class="badge bg-primary">{{ $jurusan->kode }}</span></td>
                                        <td>{{ $jurusan->nama }}</td>
                                        <td>{{ $jurusan->kuota }}</td>
                                        <td>{{ $jurusan->pendaftars_count }}</td>
                                        <td>
                                            @php $sisa = $jurusan->kuota - $jurusan->pendaftars_count; @endphp
                                            <span class="badge {{ $sisa > 0 ? 'bg-success' : 'bg-danger' }}">{{ $sisa }}</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm me-1" onclick="editJurusan({{ $jurusan->id }}, '{{ $jurusan->kode }}', '{{ $jurusan->nama }}', {{ $jurusan->kuota }})" title="Edit">
                                                ✏️
                                            </button>
                                            <form action="{{ route('admin.delete-jurusan', $jurusan) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                                    🗑️
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gelombang Tab -->
    <div class="tab-pane fade" id="gelombang" role="tabpanel">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-custom">
                    <div class="card-header">
                        <h5>➕ Tambah Gelombang</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.store-gelombang') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Gelombang</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun" class="form-control" required min="2020" max="2030" value="{{ date('Y') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tgl_selesai" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Biaya Daftar</label>
                                <input type="number" name="biaya_daftar" class="form-control" required min="0" step="1000">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card card-custom">
                    <div class="card-header">
                        <h5>📅 Daftar Gelombang</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Tahun</th>
                                        <th>Periode</th>
                                        <th>Biaya</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\Gelombang::orderBy('tahun', 'desc')->get() as $gelombang)
                                    <tr>
                                        <td>{{ $gelombang->nama }}</td>
                                        <td>{{ $gelombang->tahun }}</td>
                                        <td>{{ $gelombang->tgl_mulai->format('d/m/Y') }} - {{ $gelombang->tgl_selesai->format('d/m/Y') }}</td>
                                        <td>Rp {{ number_format($gelombang->biaya_daftar, 0, ',', '.') }}</td>
                                        <td>
                                            @if($gelombang->isAktif())
                                                <span class="badge bg-success">Aktif</span>
                                            @elseif(now() < $gelombang->tgl_mulai)
                                                <span class="badge bg-secondary">Belum Mulai</span>
                                            @else
                                                <span class="badge bg-danger">Selesai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm me-1" onclick="editGelombang({{ $gelombang->id }})" title="Edit">
                                                ✏️
                                            </button>
                                            <form action="{{ route('admin.delete-gelombang', $gelombang) }}" method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                                    🗑️
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Syarat Berkas Tab -->
    <div class="tab-pane fade" id="berkas" role="tabpanel">
        <div class="card card-custom">
            <div class="card-header">
                <h5>📋 Syarat Berkas Pendaftaran</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Berkas Wajib:</h6>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Kartu Tanda Penduduk (KTP)
                                <span class="badge bg-danger">Wajib</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Kartu Keluarga (KK)
                                <span class="badge bg-danger">Wajib</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Ijazah/SKHUN
                                <span class="badge bg-danger">Wajib</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Pas Foto 3x4
                                <span class="badge bg-danger">Wajib</span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Ketentuan File:</h6>
                        <ul class="list-group">
                            <li class="list-group-item">Format: PDF, JPG, PNG</li>
                            <li class="list-group-item">Ukuran maksimal: 2MB per file</li>
                            <li class="list-group-item">Resolusi foto minimal: 300x400 px</li>
                            <li class="list-group-item">File harus jelas dan dapat dibaca</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wilayah Tab -->
    <div class="tab-pane fade" id="wilayah" role="tabpanel">
        <div class="card card-custom">
            <div class="card-header">
                <h5>🗺️ Data Wilayah & Kodepos</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 class="text-primary">{{ \App\Models\Wilayah::distinct('provinsi')->count() }}</h4>
                                <small>Provinsi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 class="text-success">{{ \App\Models\Wilayah::distinct('kabupaten')->count() }}</h4>
                                <small>Kota/Kabupaten</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 class="text-info">{{ \App\Models\Wilayah::distinct('kecamatan')->count() }}</h4>
                                <small>Kecamatan</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-sm" id="wilayahTable">
                                <thead>
                                    <tr>
                                        <th>Provinsi</th>
                                        <th>Kota/Kabupaten</th>
                                        <th>Kecamatan</th>
                                        <th>Kelurahan</th>
                                        <th>Kodepos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\Wilayah::limit(100)->get() as $wilayah)
                                    <tr>
                                        <td>{{ $wilayah->provinsi }}</td>
                                        <td>{{ $wilayah->kabupaten }}</td>
                                        <td>{{ $wilayah->kecamatan }}</td>
                                        <td>{{ $wilayah->kelurahan }}</td>
                                        <td><span class="badge bg-secondary">{{ $wilayah->kodepos }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <small class="text-muted">Menampilkan 100 data pertama. Total: {{ \App\Models\Wilayah::count() }} wilayah</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editJurusan(id, kode, nama, kuota) {
    // Implementation for editing jurusan
    if (confirm('Edit jurusan ' + nama + '?')) {
        // You can implement modal or inline editing here
        const newKode = prompt('Kode Jurusan:', kode);
        const newNama = prompt('Nama Jurusan:', nama);
        const newKuota = prompt('Kuota:', kuota);
        
        if (newKode && newNama && newKuota) {
            // Submit form or AJAX request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/update-jurusan/${id}`;
            form.innerHTML = `
                @csrf
                @method('PUT')
                <input type="hidden" name="kode" value="${newKode}">
                <input type="hidden" name="nama" value="${newNama}">
                <input type="hidden" name="kuota" value="${newKuota}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
}

function editGelombang(id) {
    // Implementation for editing gelombang
    alert('Edit gelombang functionality - implement modal or redirect to edit page');
}

// Initialize DataTable for wilayah
$(document).ready(function() {
    $('#wilayahTable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true
    });
});
</script>
@endsection