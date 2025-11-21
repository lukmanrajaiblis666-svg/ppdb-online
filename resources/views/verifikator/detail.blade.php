@extends('layouts.app')

@section('title', 'Verifikasi Administrasi')

@section('content')
@php
    $berkasLabels = [
        'ijazah' => 'Ijazah (Wajib)',
        'rapor' => 'Rapor (Wajib)',
        'kip' => 'KIP (Opsional)',
        'kks' => 'KKS (Opsional)',
        'akta' => 'Akta Kelahiran (Wajib)',
        'kk' => 'Kartu Keluarga (Wajib)',
        'foto' => 'Pas Foto 3x4 (Wajib)'
    ];
@endphp
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="welcome-banner">
                <h2 class="mb-2">🔍 Verifikasi Administrasi</h2>
                <p class="mb-0">Cek data & berkas pendaftar - Tandai Lulus/Tolak/Perbaikan</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Info Pendaftar -->
        <div class="col-md-4">
            <div class="card card-custom mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>📋 Info Pendaftaran</h5>
                    <div>
                        <a href="{{ route('verifikator.cetak-kartu', $pendaftar) }}" class="btn btn-outline-success btn-sm me-2" target="_blank">
                            🖨️ Kartu
                        </a>
                        <a href="{{ route('verifikator.data-pendaftar') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>No. Pendaftaran:</strong><br>
                        <span class="badge bg-primary fs-6">{{ $pendaftar->no_pendaftaran }}</span>
                    </div>
                    <p><strong>Tanggal Daftar:</strong> {{ $pendaftar->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Jurusan:</strong> <span class="badge bg-info">{{ $pendaftar->jurusan->nama ?? '-' }}</span></p>
                    <p><strong>Gelombang:</strong> {{ $pendaftar->gelombang->nama ?? '-' }}</p>
                    <div class="mb-3">
                        <strong>Status Saat Ini:</strong><br>
                        @if($pendaftar->status === 'SUBMIT')
                            <span class="badge bg-warning fs-6">⏳ Menunggu Verifikasi</span>
                        @elseif($pendaftar->status === 'ADM_PASS')
                            <span class="badge bg-success fs-6">✅ Lulus Administrasi</span>
                        @elseif($pendaftar->status === 'ADM_REJECT')
                            <span class="badge bg-danger fs-6">❌ Ditolak</span>
                        @elseif($pendaftar->status === 'REVISION')
                            <span class="badge bg-warning fs-6">🔄 Perlu Perbaikan</span>
                        @else
                            <span class="badge bg-info fs-6">{{ $pendaftar->status }}</span>
                        @endif
                    </div>
                    
                    @if($pendaftar->user_verifikasi_adm)
                    <div class="alert alert-info alert-sm">
                        <small>
                            <strong>Diverifikasi oleh:</strong> {{ $pendaftar->user_verifikasi_adm }}<br>
                            <strong>Tanggal:</strong> {{ $pendaftar->tgl_verifikasi_adm?->format('d/m/Y H:i') }}
                        </small>
                    </div>
                    @endif
                    
                    @php
                        $pembayaran = $pendaftar->pembayaran()->latest()->first();
                        $totalBiaya = 5500000;
                        $totalBayar = $pendaftar->pembayaran()->where('status', 'VERIFIED')->sum('jumlah_bayar');
                        $sisaBayar = $totalBiaya - $totalBayar;
                        $isLunas = $sisaBayar <= 0;
                    @endphp
                    
                    <div class="mb-3">
                        <strong>Status Pembayaran:</strong><br>
                        @if($isLunas)
                            <span class="badge bg-success fs-6">💰 LUNAS</span>
                        @elseif($totalBayar > 0)
                            <span class="badge bg-warning fs-6">💳 CICILAN</span>
                            <small class="d-block mt-1 text-muted">
                                Terbayar: Rp {{ number_format($totalBayar) }}<br>
                                Sisa: Rp {{ number_format($sisaBayar) }}
                            </small>
                        @else
                            <span class="badge bg-danger fs-6">❌ BELUM BAYAR</span>
                        @endif
                    </div>
                    
                    @if(in_array($pendaftar->status, ['SUBMIT', 'REVISION']))
                    <div class="mt-3 d-grid gap-2">
                        <button type="button" class="btn btn-success" onclick="showVerifikasiModal('approve')">
                            <i class="fas fa-check-circle"></i> Lulus
                        </button>
                        <button type="button" class="btn btn-warning" onclick="showVerifikasiModal('revision')">
                            <i class="fas fa-edit"></i> Minta Perbaikan
                        </button>
                        <button type="button" class="btn btn-danger" onclick="showVerifikasiModal('reject')">
                            <i class="fas fa-times-circle"></i> Tolak
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Berkas Checklist -->
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>📁 Checklist Berkas</h5>
                </div>
                <div class="card-body">
                    @php
                        $mandatoryBerkas = ['ijazah', 'rapor', 'akta', 'kk', 'foto'];
                        $optionalBerkas = ['kip', 'kks'];
                        $allBerkas = array_merge($mandatoryBerkas, $optionalBerkas);
                    @endphp
                    
                    <h6 class="text-primary mb-2">✅ Berkas Wajib (5)</h6>
                    @foreach($mandatoryBerkas as $jenis)
                        @php
                            $berkas = $pendaftar->berkas->where('jenis_berkas', $jenis)->first();
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded border-primary">
                            <span class="small fw-bold">{{ $berkasLabels[$jenis] }}</span>
                            @if($berkas && $berkas->file_path)
                                @if($berkas->status === 'approved')
                                    <span class="badge bg-success"><i class="fas fa-check"></i> OK</span>
                                @elseif($berkas->status === 'rejected')
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> Ditolak</span>
                                @else
                                    <span class="badge bg-warning"><i class="fas fa-clock"></i> Review</span>
                                @endif
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-minus"></i> Belum Upload</span>
                            @endif
                        </div>
                    @endforeach
                    
                    <h6 class="text-info mb-2 mt-3">📝 Berkas Opsional (2)</h6>
                    @foreach($optionalBerkas as $jenis)
                        @php
                            $berkas = $pendaftar->berkas->where('jenis_berkas', $jenis)->first();
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded border-info">
                            <span class="small">{{ $berkasLabels[$jenis] }}</span>
                            @if($berkas && $berkas->file_path)
                                @if($berkas->status === 'approved')
                                    <span class="badge bg-success"><i class="fas fa-check"></i> OK</span>
                                @elseif($berkas->status === 'rejected')
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> Ditolak</span>
                                @else
                                    <span class="badge bg-warning"><i class="fas fa-clock"></i> Review</span>
                                @endif
                            @else
                                <span class="badge bg-info"><i class="fas fa-minus"></i> Tidak Wajib</span>
                            @endif
                        </div>
                    @endforeach
                    
                    @php
                        $mandatoryBerkas = ['ijazah', 'rapor', 'akta', 'kk', 'foto']; // 5 wajib
                        $optionalBerkas = ['kip', 'kks']; // 2 opsional
                        $approvedMandatory = $pendaftar->berkas->whereIn('jenis_berkas', $mandatoryBerkas)->where('status', 'approved')->count();
                        $approvedOptional = $pendaftar->berkas->whereIn('jenis_berkas', $optionalBerkas)->where('status', 'approved')->count();
                        $totalApproved = $approvedMandatory + $approvedOptional;
                        $completeness = ($approvedMandatory / 5) * 100; // Based on mandatory only
                    @endphp
                    
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small>Kelengkapan:</small>
                            <small>Wajib: {{ $approvedMandatory }}/5 @if($approvedOptional > 0) | Opsional: +{{ $approvedOptional }} @endif</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar {{ $completeness == 100 ? 'bg-success' : ($completeness >= 80 ? 'bg-warning' : 'bg-danger') }}" 
                                 style="width: {{ $completeness }}%"></div>
                        </div>
                        @if($approvedMandatory == 5)
                            <small class="text-success">✅ Berkas wajib lengkap - Siap diverifikasi</small>
                        @else
                            <small class="text-danger">❌ Masih kurang {{ 5 - $approvedMandatory }} berkas wajib</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Siswa -->
        <div class="col-md-8">
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>👤 Data Siswa</h5>
                </div>
                <div class="card-body">
                    @if($pendaftar->dataSiswa)
                    <div class="row">
                        <div class="col-md-8">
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
                        </div>
                        <div class="col-md-4 text-center">
                            @php
                                $fotoBerkas = $pendaftar->berkas->where('jenis_berkas', 'foto')->first();
                            @endphp
                            <div class="foto-preview">
                                @if($fotoBerkas && $fotoBerkas->file_path && file_exists(public_path('storage/' . $fotoBerkas->file_path)))
                                    <img src="{{ url('storage/' . $fotoBerkas->file_path) }}" 
                                         alt="Pas Foto" 
                                         class="img-thumbnail" 
                                         style="width: 120px; height: 160px; object-fit: cover;"
                                         onclick="showFotoModal('{{ url('storage/' . $fotoBerkas->file_path) }}')">
                                    <p class="small text-muted mt-2">Pas Foto 3x4</p>
                                @else
                                    <div class="border rounded d-flex align-items-center justify-content-center" 
                                         style="width: 120px; height: 160px; background: #f8f9fa;">
                                        <div class="text-center text-muted">
                                            📷<br>
                                            <small>Pas Foto<br>3x4</small>
                                        </div>
                                    </div>
                                    <p class="small text-muted mt-2">Belum upload</p>
                                @endif
                            </div>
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
                    <h5>👨‍👩‍👧‍👦 Data Orang Tua</h5>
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
                    <h5>🏫 Asal Sekolah</h5>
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
                            <p><strong>Nilai Rata-rata:</strong> 
                                <span class="badge {{ $pendaftar->asalSekolah->nilai_rata >= 80 ? 'bg-success' : ($pendaftar->asalSekolah->nilai_rata >= 70 ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $pendaftar->asalSekolah->nilai_rata }}
                                </span>
                            </p>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Data asal sekolah belum lengkap
                    </div>
                    @endif
                </div>
            </div>

            <!-- Berkas Detail -->
            <div class="card card-custom mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">📎 Berkas yang Sudah Diupload</h5>
                    <button class="btn btn-outline-info btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#berkasHelp">
                        <i class="fas fa-question-circle"></i> Bantuan
                    </button>
                </div>
                <div class="collapse" id="berkasHelp">
                    <div class="card-body border-bottom bg-light">
                        <h6><i class="fas fa-info-circle text-info"></i> Panduan Verifikasi Berkas:</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="small mb-0">
                                    <li><strong>Buka:</strong> Buka berkas di tab baru browser</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="small mb-0">
                                    <li><strong>Simpan:</strong> Simpan perubahan status & catatan</li>
                                    <li><strong>Ganti:</strong> Upload ulang berkas baru</li>
                                    <li><strong>Hapus:</strong> Hapus berkas secara permanen</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-warning alert-sm mt-2 mb-0">
                            <i class="fas fa-exclamation-triangle"></i> <strong>Penting:</strong> Jangan lupa klik "Simpan" setelah mengubah status atau menambah catatan!
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $berkasUploaded = $pendaftar->berkas->where('file_path', '!=', null);
                    @endphp
                    @if($berkasUploaded->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th width="20%">Berkas</th>
                                        <th width="10%">File</th>
                                        <th width="20%">Status</th>
                                        <th width="30%">Catatan</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($berkasUploaded as $berkas)
                                    <tr>
                                        <td>{{ $berkasLabels[$berkas->jenis_berkas] ?? ucfirst($berkas->jenis_berkas) }}</td>
                                        <td>
                                            <a href="{{ url('storage/' . $berkas->file_path) }}" 
                                               target="_blank" 
                                               class="btn btn-outline-primary btn-sm"
                                               title="Buka file">
                                                👁️ Buka
                                            </a>
                                        </td>
                                        <td>
                                            <select class="form-select form-select-sm berkas-status" 
                                                    data-berkas-id="{{ $berkas->id }}">
                                                <option value="pending" {{ $berkas->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $berkas->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $berkas->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm berkas-catatan" 
                                                   data-berkas-id="{{ $berkas->id }}" 
                                                   value="{{ $berkas->catatan }}"
                                                   placeholder="Catatan...">
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-success" 
                                                        onclick="updateBerkas({{ $berkas->id }})" 
                                                        title="Simpan perubahan status dan catatan">
                                                    💾 Simpan
                                                </button>
                                                <button class="btn btn-warning" 
                                                        onclick="editBerkas({{ $berkas->id }})" 
                                                        title="Ganti dengan file baru">
                                                    🔄 Ganti
                                                </button>
                                                <button class="btn btn-danger" 
                                                        onclick="deleteBerkas({{ $berkas->id }})" 
                                                        title="Hapus berkas permanen">
                                                    🗑️ Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Belum ada berkas yang diupload
                        </div>
                    @endif
                </div>
            </div>

            <!-- Log Verifikasi -->
            @if($logs->count() > 0)
            <div class="card card-custom mb-4">
                <div class="card-header">
                    <h5>📝 Log Verifikasi</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($logs as $log)
                        <div class="timeline-item mb-3">
                            <div class="d-flex">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content ms-3">
                                    <h6 class="mb-1">{{ $log->aktivitas }}</h6>
                                    <p class="mb-1 small text-muted">{{ $log->deskripsi }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $log->created_at->format('d/m/Y H:i') }}
                                        <i class="fas fa-user ms-2"></i> {{ $log->user->name ?? 'System' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="verifikasiModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="verifikasiForm" method="POST" action="{{ route('verifikator.verifikasi', $pendaftar) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="verifikasiTitle">Verifikasi Pendaftar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" id="verifikasiAction">
                    
                    <!-- Berkas Status -->
                    <div class="mb-4">
                        <h6>Status Berkas:</h6>

                        @foreach($pendaftar->berkas as $berkas)
                        <div class="row mb-2 align-items-center {{ $berkas->jenis_berkas === 'kip' ? 'border-info rounded p-1' : '' }}">
                            <div class="col-md-4">
                                <label class="form-label small">{{ $berkasLabels[$berkas->jenis_berkas] ?? ucfirst($berkas->jenis_berkas) }}</label>
                            </div>
                            <div class="col-md-4">
                                <select name="berkas_status[{{ $berkas->id }}]" class="form-select form-select-sm">
                                    <option value="pending" {{ $berkas->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $berkas->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $berkas->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="berkas_catatan[{{ $berkas->id }}]" 
                                       class="form-control form-control-sm" 
                                       value="{{ $berkas->catatan }}" 
                                       placeholder="Catatan...">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keterangan Verifikasi</label>
                        <textarea name="keterangan" class="form-control" rows="3" 
                                  placeholder="Berikan catatan atau alasan verifikasi..."></textarea>
                    </div>
                    
                    <div id="revisionNote" class="alert alert-warning" style="display: none;">
                        <strong>Catatan Perbaikan:</strong> Pendaftar akan diminta untuk memperbaiki data/berkas yang ditandai.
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

<!-- Modal Preview Foto -->
<div class="modal fade" id="fotoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">📷 Pas Foto 3x4</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoPreview" src="" alt="Pas Foto" class="img-fluid" style="max-height: 400px;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>



<!-- Modal Quick Review Berkas -->
<div class="modal fade" id="quickReviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickReviewTitle">📋 Quick Review Berkas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="quickReviewForm">
                    <input type="hidden" id="quickBerkasId">
                    <div class="mb-3">
                        <label class="form-label">Status Berkas</label>
                        <select class="form-select" id="quickStatus" required>
                            <option value="pending">⏳ Menunggu Review</option>
                            <option value="approved">✅ Disetujui</option>
                            <option value="rejected">❌ Ditolak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" id="quickCatatan" rows="3" placeholder="Catatan untuk berkas ini..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="submitQuickReview()">Update Status</button>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-marker {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-top: 4px;
}

.berkas-status, .berkas-catatan {
    font-size: 0.875rem;
}

.alert-sm {
    padding: 0.5rem;
    font-size: 0.875rem;
}

.foto-preview img {
    cursor: pointer;
    transition: transform 0.2s;
}

.foto-preview img:hover {
    transform: scale(1.05);
}

.btn-xs {
    padding: 0.125rem 0.25rem;
    font-size: 0.65rem;
    border-radius: 0.2rem;
}

/* Enhanced berkas table styling */
.table td {
    vertical-align: middle;
}

.berkas-status {
    min-width: 140px;
}

.berkas-catatan {
    min-width: 200px;
    resize: vertical;
}

/* Button group improvements */
.btn-group .btn {
    white-space: nowrap;
}

/* Status badges with better colors */
.berkas-status option[value="pending"] {
    background-color: #fff3cd;
    color: #856404;
}

.berkas-status option[value="approved"] {
    background-color: #d1e7dd;
    color: #0f5132;
}

.berkas-status option[value="rejected"] {
    background-color: #f8d7da;
    color: #721c24;
}

/* Highlight unsaved changes */
.btn-warning.unsaved-changes {
    animation: pulse-warning 2s infinite;
}

@keyframes pulse-warning {
    0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
}

/* File preview modal improvements */
#previewContent {
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}

#previewContent img {
    max-width: 100%;
    max-height: 70vh;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Tooltip improvements */
.tooltip {
    font-size: 0.875rem;
}

/* Action buttons spacing */
.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

/* File info styling */
.file-info {
    font-size: 0.75rem;
    color: #6c757d;
}

/* Loading state */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<script>
function showVerifikasiModal(action) {
    const modal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
    const title = document.getElementById('verifikasiTitle');
    const submit = document.getElementById('verifikasiSubmit');
    const actionInput = document.getElementById('verifikasiAction');
    const revisionNote = document.getElementById('revisionNote');
    
    actionInput.value = action;
    
    switch(action) {
        case 'approve':
            title.textContent = '✅ Lulus Administrasi';
            submit.textContent = 'Lulus';
            submit.className = 'btn btn-success';
            revisionNote.style.display = 'none';
            break;
        case 'reject':
            title.textContent = '❌ Tolak Pendaftar';
            submit.textContent = 'Tolak';
            submit.className = 'btn btn-danger';
            revisionNote.style.display = 'none';
            break;
        case 'revision':
            title.textContent = '🔄 Minta Perbaikan';
            submit.textContent = 'Minta Perbaikan';
            submit.className = 'btn btn-warning';
            revisionNote.style.display = 'block';
            break;
    }
    
    modal.show();
}

function updateBerkas(berkasId) {
    const status = document.querySelector(`[data-berkas-id="${berkasId}"].berkas-status`).value;
    const catatan = document.querySelector(`[data-berkas-id="${berkasId}"].berkas-catatan`).value;
    
    // Konfirmasi sebelum update
    const statusText = {
        'pending': 'Menunggu Review',
        'approved': 'Disetujui', 
        'rejected': 'Ditolak'
    };
    
    if (!confirm(`Yakin ingin mengubah status berkas menjadi "${statusText[status]}"?`)) {
        return;
    }
    
    // Show loading
    const btn = event.target.closest('button');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    btn.disabled = true;
    
    // AJAX call to update berkas status
    fetch(`/verifikator/update-berkas-by-id/${berkasId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ status, catatan })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            btn.innerHTML = '<i class="fas fa-check"></i> Tersimpan';
            btn.className = 'btn btn-success btn-sm';
            
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            alert('Gagal update berkas: ' + (data.message || 'Unknown error'));
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat update berkas');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function showFotoModal(fotoUrl) {
    const modal = new bootstrap.Modal(document.getElementById('fotoModal'));
    document.getElementById('fotoPreview').src = fotoUrl;
    modal.show();
}

function quickReviewBerkas(berkasId, jenisBerkas) {
    document.getElementById('quickBerkasId').value = berkasId;
    document.getElementById('quickReviewTitle').textContent = `📋 Quick Review: ${jenisBerkas.toUpperCase()}`;
    document.getElementById('quickStatus').value = 'approved';
    document.getElementById('quickCatatan').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('quickReviewModal'));
    modal.show();
}

function submitQuickReview() {
    const berkasId = document.getElementById('quickBerkasId').value;
    const status = document.getElementById('quickStatus').value;
    const catatan = document.getElementById('quickCatatan').value;
    
    fetch(`/verifikator/update-berkas-by-id/${berkasId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ 
            status: status, 
            catatan: catatan || null 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Status berkas berhasil diupdate');
            bootstrap.Modal.getInstance(document.getElementById('quickReviewModal')).hide();
            location.reload();
        } else {
            alert('Gagal update berkas: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat update berkas');
    });
}



function editBerkas(berkasId) {
    if (confirm('⚠️ Mengganti berkas akan menghapus file lama dan menggantinya dengan file baru.\n\nApakah Anda yakin ingin melanjutkan?')) {
        // Implementasi edit berkas - bisa redirect ke form upload
        window.open(`/verifikator/edit-berkas/${berkasId}`, '_blank');
    }
}

function deleteBerkas(berkasId) {
    if (confirm('⚠️ PERINGATAN: Menghapus berkas ini akan menghilangkan file secara permanen!\n\nTindakan ini TIDAK DAPAT DIBATALKAN.\n\nApakah Anda yakin ingin menghapus berkas ini?')) {
        // Show loading
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;
        
        fetch(`/verifikator/delete-berkas/${berkasId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Berkas berhasil dihapus');
                location.reload();
            } else {
                alert('❌ Gagal menghapus berkas: ' + (data.message || 'Unknown error'));
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Terjadi kesalahan saat menghapus berkas');
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Add change event listeners to status selects
    document.querySelectorAll('.berkas-status').forEach(select => {
        select.addEventListener('change', function() {
            const berkasId = this.dataset.berkasId;
            const row = this.closest('tr');
            const saveBtn = row.querySelector('button[onclick*="updateBerkas"]');
            
            // Highlight save button
            saveBtn.classList.add('btn-warning');
            saveBtn.classList.remove('btn-outline-success');
            saveBtn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Simpan Perubahan';
        });
    });
    
    // Add input event listeners to catatan textareas
    document.querySelectorAll('.berkas-catatan').forEach(textarea => {
        textarea.addEventListener('input', function() {
            const berkasId = this.dataset.berkasId;
            const row = this.closest('tr');
            const saveBtn = row.querySelector('button[onclick*="updateBerkas"]');
            
            // Highlight save button
            saveBtn.classList.add('btn-warning');
            saveBtn.classList.remove('btn-outline-success');
            saveBtn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Simpan Perubahan';
        });
    });
});
</script>
@endsection