@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">💰 Verifikasi Pembayaran</h2>
            <p class="mb-0">Verifikasi pembayaran pendaftar yang lulus administrasi</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Pendaftar Lulus Administrasi</h5>
            </div>
            <div class="card-body">
                @if($pendaftars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Status</th>
                                    <th>Tgl Verifikasi Adm</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftars as $pendaftar)
                                <tr>
                                    <td><strong class="text-primary">{{ $pendaftar->no_pendaftaran }}</strong></td>
                                    <td>
                                        @if($pendaftar->dataSiswa)
                                            {{ $pendaftar->dataSiswa->nama }}
                                        @else
                                            <span class="text-muted">Data belum lengkap</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pendaftar->status == 'ADM_PASS')
                                            <span class="badge bg-success">Lulus Administrasi</span>
                                        @elseif($pendaftar->status == 'PAID')
                                            <span class="badge bg-info">Sudah Bayar</span>
                                        @else
                                            <span class="badge bg-warning">{{ $pendaftar->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $pendaftar->tgl_verifikasi_adm ? $pendaftar->tgl_verifikasi_adm->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td>
                                        @if($pendaftar->status == 'ADM_PASS')
                                            <form method="POST" action="{{ route('admin.update-pembayaran', $pendaftar) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="PAID">
                                                <button type="submit" class="btn btn-sm btn-success">✅ Konfirmasi Bayar</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.update-pembayaran', $pendaftar) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="REJECT_PAYMENT">
                                                <button type="submit" class="btn btn-sm btn-danger">❌ Tolak</button>
                                            </form>
                                        @else
                                            <span class="text-muted">Sudah diverifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Tidak ada pendaftar yang perlu verifikasi pembayaran</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection