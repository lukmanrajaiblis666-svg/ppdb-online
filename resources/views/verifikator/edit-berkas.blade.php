@extends('layouts.app')

@section('title', 'Edit Berkas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="welcome-banner">
                <h2 class="mb-2">📝 Edit Berkas</h2>
                <p class="mb-0">Edit berkas {{ $berkasLabels[$berkas->jenis_berkas] ?? ucfirst($berkas->jenis_berkas) }}</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header">
                    <h5>📎 {{ $berkasLabels[$berkas->jenis_berkas] ?? ucfirst($berkas->jenis_berkas) }}</h5>
                </div>
                <div class="card-body">
                    @if($berkas->file_path)
                    <div class="alert alert-info">
                        <strong>File saat ini:</strong> {{ $berkas->nama_file }}<br>
                        <a href="{{ url('storage/' . $berkas->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="fas fa-eye"></i> Lihat File Saat Ini
                        </a>
                    </div>
                    @endif

                    <form action="{{ route('verifikator.update-file-berkas', $berkas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Upload File Baru</label>
                            <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small class="text-muted">Format: PDF, JPG, JPEG, PNG. Maksimal 2MB</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan untuk berkas ini...">{{ $berkas->catatan }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="window.close()">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $berkasLabels = [
        'ijazah' => 'Ijazah',
        'rapor' => 'Rapor',
        'kip' => 'KIP (Opsional)',
        'kks' => 'KKS',
        'akta' => 'Akta Kelahiran',
        'kk' => 'Kartu Keluarga',
        'foto' => 'Pas Foto 3x4'
    ];
@endphp
@endsection