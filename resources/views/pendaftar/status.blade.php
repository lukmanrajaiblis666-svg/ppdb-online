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
<!-- Progress Steps -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="mb-0">📈 Progress Pendaftaran</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-3">
                        <div class="progress-step {{ $pendaftar->status == 'SUBMIT' || $pendaftar->status == 'ADM_PASS' || $pendaftar->status == 'PAID' ? 'active' : '' }}">
                            <div class="step-circle">📝</div>
                            <small>Pendaftaran</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="progress-step {{ $pendaftar->status == 'ADM_PASS' || $pendaftar->status == 'PAID' ? 'active' : ($pendaftar->status == 'ADM_REJECT' ? 'rejected' : '') }}">
                            <div class="step-circle">✅</div>
                            <small>Verifikasi</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="progress-step {{ $pendaftar->status == 'PAID' ? 'active' : '' }}">
                            <div class="step-circle">💰</div>
                            <small>Pembayaran</small>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="progress-step">
                            <div class="step-circle">🎓</div>
                            <small>Lulus</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
                        <td><span class="badge bg-primary">{{ $pendaftar->no_pendaftaran }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $pendaftar->dataSiswa->nama ?? 'Belum diisi' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jurusan:</strong></td>
                        <td>{{ $pendaftar->jurusan->nama ?? 'Belum dipilih' }}</td>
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
                    @if($pendaftar->keterangan_verifikasi)
                    <tr>
                        <td><strong>Keterangan:</strong></td>
                        <td><small class="text-muted">{{ $pendaftar->keterangan_verifikasi }}</small></td>
                    </tr>
                    @endif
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
                <!-- Checklist Berkas -->
                <div class="mb-4">
                    <h6 class="text-muted mb-3">📋 Berkas yang Diperlukan:</h6>
                    @php
                        $uploadedBerkas = $berkas->filter(function($file) {
                            return $file->nama_file && $file->file_path && $file->ukuran_kb > 0;
                        });
                        $requiredDocs = [
                            'ijazah' => ['label' => 'Ijazah/SKHUN', 'required' => true],
                            'rapor' => ['label' => 'Rapor Semester Akhir', 'required' => true],
                            'akta' => ['label' => 'Akta Kelahiran', 'required' => true],
                            'kk' => ['label' => 'Kartu Keluarga', 'required' => true],
                            'foto' => ['label' => 'Pas Foto 3x4', 'required' => true]
                        ];
                        $optionalDocs = [
                            'kip' => ['label' => 'KIP (Kartu Indonesia Pintar)', 'required' => false],
                            'kks' => ['label' => 'KKS (Kartu Keluarga Sejahtera)', 'required' => false]
                        ];
                        $uploadedTypes = $uploadedBerkas->pluck('jenis_berkas')->toArray();
                    @endphp
                    
                    <!-- Berkas Wajib -->
                    <div class="mb-3">
                        <small class="fw-bold text-danger">📌 Berkas Wajib:</small>
                        @foreach($requiredDocs as $type => $doc)
                            <div class="d-flex align-items-center mb-2 ms-2">
                                @if(in_array($type, $uploadedTypes))
                                    <span class="badge bg-success me-2">✅</span>
                                @else
                                    <span class="badge bg-danger me-2">❌</span>
                                @endif
                                <small>{{ $doc['label'] }}</small>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Berkas Opsional -->
                    <div class="mb-3">
                        <small class="fw-bold text-info">📎 Berkas Opsional:</small>
                        @foreach($optionalDocs as $type => $doc)
                            <div class="d-flex align-items-center mb-2 ms-2">
                                @if(in_array($type, $uploadedTypes))
                                    <span class="badge bg-success me-2">✅</span>
                                @else
                                    <span class="badge bg-secondary me-2">⚪</span>
                                @endif
                                <small>{{ $doc['label'] }}</small>
                                @if(!in_array($type, $uploadedTypes))
                                    <small class="text-muted ms-1">(tidak wajib)</small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <hr>
                
                <form method="POST" action="{{ route('pendaftar.upload-berkas') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jenis Berkas</label>
                        <select name="jenis_berkas" class="form-control" required>
                            <option value="">Pilih Jenis Berkas</option>
                            <optgroup label="📌 Berkas Wajib">
                                <option value="IJAZAH">Ijazah/SKHUN</option>
                                <option value="RAPOR">Rapor Semester Akhir</option>
                                <option value="AKTA">Akta Kelahiran</option>
                                <option value="KK">Kartu Keluarga</option>
                                <option value="FOTO">Pas Foto 3x4</option>
                            </optgroup>
                            <optgroup label="📎 Berkas Opsional">
                                <option value="KIP">KIP (Kartu Indonesia Pintar)</option>
                                <option value="KKS">KKS (Kartu Keluarga Sejahtera)</option>
                            </optgroup>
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
                @if($uploadedBerkas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Jenis Berkas</th>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Tanggal Upload</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($uploadedBerkas as $file)
                                <tr>
                                    <td>
                                        @php
                                            $isOptional = in_array(strtolower($file->jenis_berkas), ['kip', 'kks']);
                                            $badgeClass = $isOptional ? 'bg-info' : 'bg-primary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ strtoupper($file->jenis_berkas) }}</span>
                                        @if($isOptional)
                                            <small class="text-muted d-block">opsional</small>
                                        @endif
                                    </td>
                                    <td>{{ $file->nama_file ?: 'File tidak tersedia' }}</td>
                                    <td>{{ $file->ukuran_kb > 0 ? number_format($file->ukuran_kb, 0) . ' KB' : '0 KB' }}</td>
                                    <td>{{ $file->updated_at ? $file->updated_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>
                                        @if($file->status === 'approved')
                                            <span class="badge bg-success">✅ Approved</span>
                                        @elseif($file->status === 'rejected')
                                            <span class="badge bg-danger">❌ Rejected</span>
                                        @else
                                            <span class="badge bg-warning">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($file->file_path && file_exists(public_path('storage/' . $file->file_path)))
                                            <a href="{{ url('storage/' . $file->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                👁️ Lihat
                                            </a>
                                        @else
                                            <span class="text-muted">File tidak tersedia</span>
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
                        <small class="text-muted">Gunakan form di samping untuk mengupload berkas</small>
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

@push('styles')
<style>
.progress-step {
    text-align: center;
    margin-bottom: 20px;
}

.step-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 10px;
    border: 3px solid #e9ecef;
    transition: all 0.3s ease;
}

.progress-step.active .step-circle {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

.progress-step.rejected .step-circle {
    background: #dc3545;
    border-color: #dc3545;
    color: white;
}

.progress-step small {
    font-weight: 600;
    color: #6c757d;
}

.progress-step.active small {
    color: #28a745;
    font-weight: 700;
}

.progress-step.rejected small {
    color: #dc3545;
    font-weight: 700;
}

/* Berkas Checklist Styling */
.berkas-section {
    border-left: 3px solid #dee2e6;
    padding-left: 15px;
    margin-bottom: 15px;
}

.berkas-section.required {
    border-left-color: #dc3545;
}

.berkas-section.optional {
    border-left-color: #17a2b8;
}

.berkas-item {
    transition: all 0.2s ease;
    padding: 5px 0;
}

.berkas-item:hover {
    background-color: #f8f9fa;
    border-radius: 5px;
    padding-left: 10px;
}

optgroup {
    font-weight: bold;
    color: #495057;
}

optgroup option {
    font-weight: normal;
    padding-left: 20px;
}
</style>
@endpush