@extends('layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📊 Status Pendaftaran</h2>
            <p class="mb-0">Pantau progress pendaftaran dan upload berkas</p>
        </div>
    </div>
</div>

@if($pendaftar)
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="mb-0">📋 Informasi Pendaftaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>No. Pendaftaran:</strong></td>
                        <td>{{ $pendaftar->no_pendaftaran }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @php
                                $statusClass = [
                                    'SUBMIT' => 'bg-warning',
                                    'ADM_PASS' => 'bg-success',
                                    'ADM_REJECT' => 'bg-danger',
                                    'PAID' => 'bg-info',
                                    'LULUS' => 'bg-primary',
                                ][$pendaftar->status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $pendaftar->getStatusTextAttribute() }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Daftar:</strong></td>
                        <td>{{ $pendaftar->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="mb-0">📄 Upload Berkas</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('pendaftar.upload-berkas') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jenis Berkas</label>
                        <select name="jenis_berkas" class="form-control" required>
                            <option value="">Pilih Jenis Berkas</option>
                            <option value="IJAZAH">Ijazah</option>
                            <option value="RAPOR">Rapor</option>
                            <option value="KIP">KIP</option>
                            <option value="KKS">KKS</option>
                            <option value="AKTA">Akta Kelahiran</option>
                            <option value="KK">Kartu Keluarga</option>
                            <option value="LAINNYA">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Berkas</label>
                        <input type="file" name="berkas" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Format: PDF, JPG, PNG. Max: 2MB</small>
                    </div>
                    <button type="submit" class="btn btn-primary-custom">📤 Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="mb-0">📁 Berkas yang Sudah Diupload</h5>
            </div>
            <div class="card-body">
                @if($berkas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Jenis Berkas</th>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Tanggal Upload</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($berkas as $file)
                                <tr>
                                    <td><span class="badge bg-info">{{ $file->jenis }}</span></td>
                                    <td>{{ $file->nama_file }}</td>
                                    <td>{{ number_format($file->ukuran_kb, 0) }} KB</td>
                                    <td>{{ $file->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($file->valid)
                                            <span class="badge bg-success">Valid</span>
                                        @else
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada berkas yang diupload</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body text-center py-5">
                <h4>📝 Anda Belum Melakukan Pendaftaran</h4>
                <p class="text-muted">Silakan lengkapi form pendaftaran terlebih dahulu</p>
                <a href="{{ route('pendaftar.form') }}" class="btn btn-primary-custom">
                    📝 Isi Form Pendaftaran
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection