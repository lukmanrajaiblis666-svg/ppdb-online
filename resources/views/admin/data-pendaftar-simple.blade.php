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
                                        <span class="badge bg-warning">{{ $pendaftar->status ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        {{ $pendaftar->created_at ? $pendaftar->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">Detail</button>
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