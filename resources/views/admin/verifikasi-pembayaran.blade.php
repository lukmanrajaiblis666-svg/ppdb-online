@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@php
use Illuminate\Support\Facades\Storage;
@endphp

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
                @if($pembayarans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Jenis Pembayaran</th>
                                    <th>Jumlah</th>
                                    <th>Bank Tujuan</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Bukti Transfer</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayarans as $pembayaran)
                                <tr>
                                    <td><strong class="text-primary">{{ $pembayaran->pendaftar->no_pendaftaran }}</strong></td>
                                    <td>
                                        @if($pembayaran->pendaftar->dataSiswa)
                                            {{ $pembayaran->pendaftar->dataSiswa->nama }}
                                        @elseif($pembayaran->pendaftar->user)
                                            {{ $pembayaran->pendaftar->user->name }}
                                        @else
                                            <span class="text-muted">Data belum lengkap</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $pembayaran->jenis_pembayaran }}</span>
                                    </td>
                                    <td>
                                        <strong>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</strong>
                                        @if($pembayaran->sisa_bayar > 0)
                                            <br><small class="text-danger">Sisa: Rp {{ number_format($pembayaran->sisa_bayar, 0, ',', '.') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $pembayaran->bank_tujuan ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        {{ $pembayaran->tanggal_bayar->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ Storage::url($pembayaran->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            👁️ Lihat Bukti
                                        </a>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.update-pembayaran', $pembayaran->id) }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="VERIFIED">
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi pembayaran ini?')">
                                                ✅ Verifikasi
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.update-pembayaran', $pembayaran->id) }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="REJECTED">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pembayaran ini?')">
                                                ❌ Tolak
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Tidak ada pembayaran yang perlu diverifikasi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection