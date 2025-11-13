@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📈 Laporan PPDB</h2>
            <p class="mb-0">Laporan dan statistik penerimaan peserta didik baru</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Total Pendaftar</h6>
                        <h3 class="fw-bold text-primary">{{ $stats['total_pendaftar'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-primary rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">👥</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Lulus Administrasi</h6>
                        <h3 class="fw-bold text-success">{{ $stats['lulus_adm'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-success rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">✅</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Sudah Bayar</h6>
                        <h3 class="fw-bold text-info">{{ $stats['sudah_bayar'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-info rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">💰</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom stat-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h6 class="card-title text-muted mb-2">Lulus Seleksi</h6>
                        <h3 class="fw-bold text-warning">{{ $stats['lulus_seleksi'] }}</h3>
                    </div>
                    <div class="col-4 text-end">
                        <div class="bg-warning rounded-circle p-3 d-inline-flex">
                            <span style="font-size: 24px;">🎓</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📊 Statistik Per Jurusan</h5>
            </div>
            <div class="card-body">
                @if($jurusan_stats->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Jurusan</th>
                                    <th>Kuota</th>
                                    <th>Pendaftar</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jurusan_stats as $jurusan)
                                <tr>
                                    <td><span class="badge badge-custom">{{ $jurusan->kode }}</span></td>
                                    <td>{{ $jurusan->nama }}</td>
                                    <td>{{ $jurusan->kuota }}</td>
                                    <td>{{ $jurusan->pendaftars_count }}</td>
                                    <td>
                                        @php
                                            $percentage = $jurusan->kuota > 0 ? round(($jurusan->pendaftars_count / $jurusan->kuota) * 100, 1) : 0;
                                        @endphp
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" style="width: {{ min(100, $percentage) }}%">
                                                {{ $percentage }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">📭 Belum ada data jurusan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">📄 Export Laporan</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary">📊 Export Excel</button>
                    <button class="btn btn-outline-danger">📄 Export PDF</button>
                    <button class="btn btn-outline-success">📈 Grafik Statistik</button>
                </div>
            </div>
        </div>
        
        <div class="card card-custom mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">📅 Filter Periode</h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">Filter</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection