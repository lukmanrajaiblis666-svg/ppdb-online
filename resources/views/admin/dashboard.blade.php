@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="welcome-banner">
            <h2 class="mb-2">📊 Dashboard Admin Panitia</h2>
            <p class="mb-0">Ringkasan Operasional PPDB - {{ date('d/m/Y') }}</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-body">
                <div class="row text-center">

                    <div class="col-md-3">
                        <a href="{{ route('admin.monitoring-berkas') }}" class="btn btn-outline-success btn-sm w-100">
                            📋 Monitoring Berkas
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.peta-sebaran') }}" class="btn btn-outline-info btn-sm w-100">
                            🗺️ Peta Sebaran
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Harian -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <div class="icon-circle bg-primary text-white me-2">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3 class="text-primary mb-0">{{ $today_stats['pendaftar_hari_ini'] }}</h3>
                </div>
                <p class="mb-0 small">Pendaftar Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <div class="icon-circle bg-success text-white me-2">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-success mb-0">{{ $today_stats['terverifikasi_hari_ini'] }}</h3>
                </div>
                <p class="mb-0 small">Terverifikasi Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <div class="icon-circle bg-info text-white me-2">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3 class="text-info mb-0">{{ $today_stats['terbayar_hari_ini'] }}</h3>
                </div>
                <p class="mb-0 small">Terbayar Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-custom text-center">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <div class="icon-circle bg-warning text-white me-2">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-warning mb-0">{{ number_format(($today_stats['terverifikasi_hari_ini'] / max($today_stats['pendaftar_hari_ini'], 1)) * 100, 1) }}%</h3>
                </div>
                <p class="mb-0 small">Tingkat Verifikasi</p>
            </div>
        </div>
    </div>
</div>

<!-- Grafik dan Tabel -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5>📈 Grafik 7 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="dailyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5>📋 Ringkasan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Total Pendaftar:</strong> {{ $jurusan_stats->sum('pendaftars_count') }}
                </div>
                <div class="mb-3">
                    <strong>Total Terverifikasi:</strong> {{ $jurusan_stats->sum('terverifikasi') }}
                </div>
                <div class="mb-3">
                    <strong>Total Terbayar:</strong> {{ $jurusan_stats->sum('terbayar') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Per Jurusan -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5>🎯 Statistik Per Jurusan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Jurusan</th>
                                <th>Kuota</th>
                                <th>Pendaftar</th>
                                <th>Terverifikasi</th>
                                <th>Terbayar</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jurusan_stats as $jurusan)
                            <tr>
                                <td><span class="badge bg-primary">{{ $jurusan->kode }}</span></td>
                                <td>{{ $jurusan->nama }}</td>
                                <td>{{ $jurusan->kuota }}</td>
                                <td>{{ $jurusan->pendaftars_count }}</td>
                                <td>{{ $jurusan->terverifikasi }}</td>
                                <td>{{ $jurusan->terbayar }}</td>
                                <td>
                                    @php
                                        $progress = $jurusan->kuota > 0 ? ($jurusan->pendaftars_count / $jurusan->kuota) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar" style="width: {{ min(100, $progress) }}%">
                                            {{ number_format($progress, 1) }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Per Gelombang -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header">
                <h5>📅 Statistik Per Gelombang</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Gelombang</th>
                                <th>Tahun</th>
                                <th>Periode</th>
                                <th>Pendaftar</th>
                                <th>Terverifikasi</th>
                                <th>Terbayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($gelombang_stats as $gelombang)
                            <tr>
                                <td>{{ $gelombang->nama }}</td>
                                <td>{{ $gelombang->tahun }}</td>
                                <td>{{ date('d/m/Y', strtotime($gelombang->tgl_mulai)) }} - {{ date('d/m/Y', strtotime($gelombang->tgl_selesai)) }}</td>
                                <td>{{ $gelombang->pendaftars_count }}</td>
                                <td>{{ $gelombang->terverifikasi }}</td>
                                <td>{{ $gelombang->terbayar }}</td>
                                <td>
                                    @if(now()->between($gelombang->tgl_mulai, $gelombang->tgl_selesai))
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif(now() < $gelombang->tgl_mulai)
                                        <span class="badge bg-secondary">Belum Mulai</span>
                                    @else
                                        <span class="badge bg-danger">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Management -->
<div class="row">
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <h5>👥 Tambah User</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.store-user') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="hp" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="keuangan">Keuangan</option>
                            <option value="verifikator_adm">Verifikator</option>
                            <option value="kepsek">Kepala Sekolah</option>
                            <option value="manajemen">Manajemen</option>
                            <option value="pendaftar">Pendaftar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Tambah User</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <h5>👥 Daftar User</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\User::all() as $user)
                            <tr>
                                <td>{{ $user->nama ?? $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @switch($user->role)
                                        @case('admin')
                                            <span class="badge bg-danger">Admin</span>
                                            @break
                                        @case('keuangan')
                                            <span class="badge bg-success">Keuangan</span>
                                            @break
                                        @case('verifikator_adm')
                                            <span class="badge bg-info">Verifikator</span>
                                            @break
                                        @case('kepsek')
                                            <span class="badge bg-warning">Kepala Sekolah</span>
                                            @break
                                        @case('manajemen')
                                            <span class="badge bg-primary">Manajemen</span>
                                            @break
                                        @case('pendaftar')
                                            <span class="badge bg-secondary">Pendaftar</span>
                                            @break
                                        @default
                                            <span class="badge bg-light text-dark">{{ $user->role }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    @if($user->aktif ?? true)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->id !== auth()->id())
                                        <button class="btn btn-warning btn-sm me-1" onclick="openEditModal({{ $user->id }}, '{{ $user->nama ?? $user->name }}', '{{ $user->email }}', '{{ $user->hp ?? '' }}', '{{ $user->role }}')" title="Edit">
                                            ✏️
                                        </button>
                                        <form action="{{ route('admin.delete-user', $user) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')" title="Hapus">
                                                🗑️
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">Current User</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
</style>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏️ Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="hp" id="edit_hp" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="edit_role" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="keuangan">Keuangan</option>
                            <option value="verifikator_adm">Verifikator</option>
                            <option value="kepsek">Kepala Sekolah</option>
                            <option value="manajemen">Manajemen</option>
                            <option value="pendaftar">Pendaftar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" name="password" id="edit_password" class="form-control" minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function openEditModal(id, nama, email, hp, role) {
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_hp').value = hp;
    document.getElementById('edit_role').value = role;
    document.getElementById('edit_password').value = '';
    document.getElementById('editUserForm').action = `/admin/update-user/${id}`;
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}
const chartData = @json($chart_data);
const ctx = document.getElementById('dailyChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.map(item => item.tanggal),
        datasets: [{
            label: 'Pendaftar',
            data: chartData.map(item => item.pendaftar),
            borderColor: '#4a90e2',
            backgroundColor: 'rgba(74, 144, 226, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Terverifikasi',
            data: chartData.map(item => item.terverifikasi),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Terbayar',
            data: chartData.map(item => item.terbayar),
            borderColor: '#17a2b8',
            backgroundColor: 'rgba(23, 162, 184, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                backgroundColor: 'rgba(0,0,0,0.8)',
                titleColor: 'white',
                bodyColor: 'white'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            },
            x: {
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            }
        }
    }
});
</script>
@endsection