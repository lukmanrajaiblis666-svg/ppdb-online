@extends('layouts.app')

@section('title', 'Master Gelombang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📅 Master Gelombang</h2>
            <p class="mb-0">Kelola periode gelombang pendaftaran</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">➕ Tambah Gelombang</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.store-gelombang') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Gelombang</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Daftar Gelombang</h5>
            </div>
            <div class="card-body">
                @if($gelombangs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Gelombang</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gelombangs as $gelombang)
                                <tr>
                                    <td><strong>{{ $gelombang->nama }}</strong></td>
                                    <td>{{ $gelombang->tgl_mulai ? date('d/m/Y', strtotime($gelombang->tgl_mulai)) : 'N/A' }}</td>
                                    <td>{{ $gelombang->tgl_selesai ? date('d/m/Y', strtotime($gelombang->tgl_selesai)) : 'N/A' }}</td>
                                    <td>
                                        @php
                                            $now = now();
                                            $mulai = $gelombang->tgl_mulai ? \Carbon\Carbon::parse($gelombang->tgl_mulai) : null;
                                            $selesai = $gelombang->tgl_selesai ? \Carbon\Carbon::parse($gelombang->tgl_selesai) : null;
                                        @endphp
                                        @if($mulai && $selesai)
                                            @if($now < $mulai)
                                                <span class="badge bg-secondary">Belum Mulai</span>
                                            @elseif($now > $selesai)
                                                <span class="badge bg-danger">Selesai</span>
                                            @else
                                                <span class="badge bg-success">Aktif</span>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Data Tidak Lengkap</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">Edit</button>
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada data gelombang</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection