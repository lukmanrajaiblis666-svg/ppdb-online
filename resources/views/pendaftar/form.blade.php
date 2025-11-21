@extends('layouts.app')

@section('title', 'Form Pendaftaran')

@section('content')
@php
    $pendaftar = \App\Models\Pendaftar::with(['dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang'])
        ->where('user_id', auth()->id())->first();
    $isEdit = $pendaftar ? true : false;
@endphp

<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">
                @if($isEdit)
                    ✏️ Edit Data Pendaftaran
                @else
                    📝 Form Pendaftaran
                @endif
            </h2>
            <p class="mb-0">
                @if($isEdit)
                    Ubah data pendaftaran Anda jika diperlukan
                @else
                    Lengkapi data pendaftaran Anda dengan benar
                @endif
            </p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body">
                <form method="POST" action="{{ route('pendaftar.submit') }}">
                    @csrf
                    
                    <!-- Pilihan Gelombang dan Jurusan -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Gelombang Pendaftaran</label>
                            <select name="gelombang_id" class="form-control" required {{ $isEdit ? 'disabled' : '' }}>
                                <option value="">Pilih Gelombang</option>
                                @foreach($gelombangs as $gelombang)
                                    <option value="{{ $gelombang->id }}" {{ $isEdit && $pendaftar->gelombang_id == $gelombang->id ? 'selected' : '' }}>
                                        {{ $gelombang->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isEdit)
                                <input type="hidden" name="gelombang_id" value="{{ $pendaftar->gelombang_id }}">
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan Pilihan</label>
                            <select name="jurusan_id" class="form-control" required {{ $isEdit ? 'disabled' : '' }}>
                                <option value="">Pilih Jurusan</option>
                                @foreach($jurusans as $jurusan)
                                    <option value="{{ $jurusan->id }}" {{ $isEdit && $pendaftar->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                                        {{ $jurusan->kode }} - {{ $jurusan->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isEdit)
                                <input type="hidden" name="jurusan_id" value="{{ $pendaftar->jurusan_id }}">
                            @endif
                        </div>
                    </div>

                    <!-- Data Siswa -->
                    <h5 class="mb-3">👨‍🎓 Data Siswa</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" value="{{ $isEdit ? $pendaftar->dataSiswa->nik : '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control" value="{{ $isEdit ? $pendaftar->dataSiswa->nisn : '' }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $isEdit ? $pendaftar->dataSiswa->nama : '' }}" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jk" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="L" {{ $isEdit && $pendaftar->dataSiswa->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ $isEdit && $pendaftar->dataSiswa->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tmp_lahir" class="form-control" value="{{ $isEdit ? $pendaftar->dataSiswa->tmp_lahir : '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" value="{{ $isEdit ? $pendaftar->dataSiswa->tgl_lahir : '' }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ $isEdit ? $pendaftar->dataSiswa->alamat : '' }}</textarea>
                    </div>

                    <!-- Data Orang Tua -->
                    <h5 class="mb-3">👨‍👩‍👧 Data Orang Tua</h5>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="nama_ayah" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->nama_ayah : '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pekerjaan Ayah</label>
                            <input type="text" name="pekerjaan_ayah" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->pekerjaan_ayah : '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">HP Ayah</label>
                            <input type="text" name="hp_ayah" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->hp_ayah : '' }}" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="nama_ibu" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->nama_ibu : '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pekerjaan Ibu</label>
                            <input type="text" name="pekerjaan_ibu" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->pekerjaan_ibu : '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">HP Ibu</label>
                            <input type="text" name="hp_ibu" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->hp_ibu : '' }}" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Nama Wali (Opsional)</label>
                            <input type="text" name="wali_nama" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->wali_nama : '' }}" placeholder="Jika ada">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">HP Wali (Opsional)</label>
                            <input type="text" name="wali_hp" class="form-control" value="{{ $isEdit ? $pendaftar->dataOrtu->wali_hp : '' }}" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <!-- Asal Sekolah -->
                    <h5 class="mb-3">🏢 Asal Sekolah</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">NPSN</label>
                            <input type="text" name="npsn" class="form-control" value="{{ $isEdit ? $pendaftar->asalSekolah->npsn : '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" value="{{ $isEdit ? $pendaftar->asalSekolah->nama_sekolah : '' }}" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Kabupaten</label>
                            <input type="text" name="kabupaten" class="form-control" value="{{ $isEdit ? $pendaftar->asalSekolah->kabupaten : '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nilai Rata-rata</label>
                            <input type="number" name="nilai_rata" class="form-control" value="{{ $isEdit ? $pendaftar->asalSekolah->nilai_rata : '' }}" step="0.01" min="0" max="100" required>
                        </div>
                    </div>

                    <h5 class="mb-3">🌍 Wilayah Domisili</h5>
<div class="mb-4">
    <label class="form-label">Pilih Wilayah</label>
    <select name="wilayah_id" class="form-control" required>
        <option value="">Pilih Wilayah</option>
        @foreach($wilayahs as $wilayah)
            <option value="{{ $wilayah->id }}" {{ $isEdit && $pendaftar->dataSiswa->wilayah_id == $wilayah->id ? 'selected' : '' }}>
                {{ $wilayah->nama }}
            </option>
        @endforeach
    </select>
</div>

                    <button type="submit" class="btn btn-primary-custom btn-lg">
                        @if($isEdit)
                            ✏️ Update Data
                        @else
                            📝 Submit Pendaftaran
                        @endif
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection