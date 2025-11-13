@extends('layouts.app')

@section('title', 'Master Jurusan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">🎯 Master Jurusan</h2>
            <p class="mb-0">Kelola data jurusan dan kuota penerimaan</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0" id="form-title">➕ Tambah Jurusan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.store-jurusan') }}" id="jurusan-form">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="form-method">
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan</label>
                        <input type="text" name="kode" class="form-control" id="kode" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan</label>
                        <input type="text" name="nama" class="form-control" id="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuota</label>
                        <input type="number" name="kuota" class="form-control" id="kuota" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100" id="submit-btn">Simpan</button>
                    <button type="button" class="btn btn-secondary w-100 mt-2" id="cancel-btn" onclick="resetForm()" style="display: none;">Batal</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Daftar Jurusan</h5>
            </div>
            <div class="card-body">
                @if($jurusans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Jurusan</th>
                                    <th>Kuota</th>
                                    <th>Pendaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jurusans as $jurusan)
                                <tr>
                                    <td><span class="badge badge-custom">{{ $jurusan->kode }}</span></td>
                                    <td>{{ $jurusan->nama }}</td>
                                    <td>{{ $jurusan->kuota }}</td>
                                    <td>{{ $jurusan->pendaftars_count ?? 0 }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editJurusan({{ $jurusan->id }}, '{{ $jurusan->kode }}', '{{ $jurusan->nama }}', {{ $jurusan->kuota }})">Edit</button>
                                        <form method="POST" action="{{ route('admin.delete-jurusan', $jurusan) }}" class="d-inline" onsubmit="return confirm('Yakin hapus jurusan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada data jurusan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editJurusan(id, kode, nama, kuota) {
    document.getElementById('form-title').innerHTML = '✏️ Edit Jurusan';
    document.getElementById('jurusan-form').action = `/admin/update-jurusan/${id}`;
    document.getElementById('form-method').value = 'PUT';
    document.getElementById('kode').value = kode;
    document.getElementById('nama').value = nama;
    document.getElementById('kuota').value = kuota;
    document.getElementById('submit-btn').innerHTML = 'Update';
    document.getElementById('cancel-btn').style.display = 'block';
}

function resetForm() {
    document.getElementById('form-title').innerHTML = '➕ Tambah Jurusan';
    document.getElementById('jurusan-form').action = '{{ route('admin.store-jurusan') }}';
    document.getElementById('form-method').value = 'POST';
    document.getElementById('kode').value = '';
    document.getElementById('nama').value = '';
    document.getElementById('kuota').value = '';
    document.getElementById('submit-btn').innerHTML = 'Simpan';
    document.getElementById('cancel-btn').style.display = 'none';
}
</script>
@endpush