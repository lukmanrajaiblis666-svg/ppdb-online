@extends('layouts.app')

@section('title', 'Data Pendaftar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">👥 Data Pendaftar</h2>
            <p class="mb-0">Kelola dan verifikasi data pendaftar PPDB {{ date('Y') }}</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Daftar Pendaftar</h5>
            </div>
            <div class="card-body">
                @if(isset($pendaftars) && $pendaftars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama Siswa</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftars as $pendaftar)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $pendaftar->no_pendaftaran ?? 'N/A' }}</strong>
                                    </td>
                                    <td>
                                        @if($pendaftar->dataSiswa)
                                            <div>
                                                <strong>{{ $pendaftar->dataSiswa->nama }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $pendaftar->user ? $pendaftar->user->email : 'N/A' }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Data belum lengkap</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pendaftar->jurusan)
                                            <span class="badge badge-custom">{{ $pendaftar->jurusan->kode }}</span>
                                            <br>
                                            <small class="text-muted">{{ $pendaftar->jurusan->nama }}</small>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'SUBMIT' => 'bg-warning',
                                                'ADM_PASS' => 'bg-success',
                                                'ADM_REJECT' => 'bg-danger',
                                                'PAID' => 'bg-info',
                                            ][$pendaftar->status] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $pendaftar->getStatusTextAttribute() }}</span>
                                    </td>
                                    <td>
                                        {{ $pendaftar->created_at ? $pendaftar->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">👁️ Detail</button>
                                        @if($pendaftar->status == 'SUBMIT')
                                            <button class="btn btn-sm btn-outline-success">✅ Terima</button>
                                            <button class="btn btn-sm btn-outline-danger">❌ Tolak</button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada data pendaftar</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection