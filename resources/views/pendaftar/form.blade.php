@extends('layouts.app')

@section('title', 'Form Pendaftaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📝 Form Pendaftaran</h2>
            <p class="mb-0">Lengkapi data pendaftaran Anda dengan benar</p>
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
                            <select name="gelombang_id" class="form-control" required>
                                <option value="">Pilih Gelombang</option>
                                @foreach($gelombangs as $gelombang)
                                    <option value="{{ $gelombang->id }}">{{ $gelombang->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan Pilihan</label>
                            <select name="jurusan_id" class="form-control" required>
                                <option value="">Pilih Jurusan</option>
                                @foreach($jurusans as $jurusan)
                                    <option value="{{ $jurusan->id }}">{{ $jurusan->kode }} - {{ $jurusan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Data Siswa -->
                    <h5 class="mb-3">👨‍🎓 Data Siswa</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jk" class="form-control" required>
                                <option value="">Pilih</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tmp_lahir" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>

                    <!-- Data Orang Tua -->
                    <h5 class="mb-3">👨‍👩‍👧 Data Orang Tua</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="nama_ayah" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pekerjaan Ayah</label>
                            <input type="text" name="pekerjaan_ayah" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="nama_ibu" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pekerjaan Ibu</label>
                            <input type="text" name="pekerjaan_ibu" class="form-control" required>
                        </div>
                    </div>

                    <!-- Asal Sekolah -->
                    <h5 class="mb-3">🏢 Asal Sekolah</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">NPSN</label>
                            <input type="text" name="npsn" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Kabupaten</label>
                            <input type="text" name="kabupaten" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nilai Rata-rata</label>
                            <input type="number" name="nilai_rata" class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                    </div>

                    <h5 class="mb-3">🌍 Wilayah Domisili</h5>
<div class="mb-4">
    <label class="form-label">Pilih Wilayah</label>
    <select name="wilayah_id" class="form-control" required>
        <option value="">Pilih Wilayah</option>
        @foreach($wilayahs as $wilayah)
            <option value="{{ $wilayah->id }}">{{ $wilayah->nama }}</option>
        @endforeach
    </select>
</div>

                    <button type="submit" class="btn btn-primary-custom btn-lg">
                        📝 Submit Pendaftaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection