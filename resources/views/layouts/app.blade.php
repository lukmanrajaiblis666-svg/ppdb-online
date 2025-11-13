<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #4a90e2;
            --light-blue: #87ceeb;
            --very-light-blue: #e6f2ff;
            --white: #ffffff;
            --dark-blue: #2c5aa0;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue)) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card-custom {
            background: var(--white);
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(74, 144, 226, 0.15);
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 6px;
            padding: 6px 15px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
            border-color: rgba(255,255,255,0.5);
            transform: translateY(-1px);
        }
        
        .sidebar-custom {
            background: linear-gradient(180deg, var(--primary-blue), var(--dark-blue));
            color: white;
            min-height: 100vh;
            border-radius: 0 20px 20px 0;
        }
        
        .sidebar-custom .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .sidebar-custom .nav-link:hover,
        .sidebar-custom .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .badge-custom {
            background: linear-gradient(135deg, var(--light-blue), var(--primary-blue));
            color: white;
            font-weight: 500;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--very-light-blue), var(--white));
            border-left: 4px solid var(--primary-blue);
        }
        
        .table-custom {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .table-custom thead {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
        }
        
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .user-info {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 10px 15px;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                🎓 PPDB Online
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    @auth
                        <div class="d-flex align-items-center">
                            <div class="user-info">
                                <span class="navbar-text">
                                    👋 Halo, <strong>{{ auth()->user()->name }}</strong>
                                    <span class="badge badge-custom ms-2">{{ auth()->user()->role }}</span>
                                </span>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-logout">
                                    🚪 Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">🔐 Login</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm ms-2">📝 Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin','keuangan']))
            <!-- Sidebar untuk Admin -->
            <div class="col-md-3 col-lg-2 sidebar-custom">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                               href="{{ route('admin.dashboard') }}">
                                📊 Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.data-pendaftar') ? 'active' : '' }}" 
                               href="{{ route('admin.data-pendaftar') }}">
                                👥 Data Pendaftar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.master-jurusan') ? 'active' : '' }}" 
                               href="{{ route('admin.master-jurusan') }}">
                                🎯 Master Jurusan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.master-gelombang') ? 'active' : '' }}" 
                               href="{{ route('admin.master-gelombang') }}">
                                📅 Gelombang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.verifikasi-pembayaran') ? 'active' : '' }}" 
                               href="{{ route('admin.verifikasi-pembayaran') }}">
                                💰 Verifikasi Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}" 
                               href="{{ route('admin.laporan') }}">
                                📈 Laporan
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link text-start w-100" style="background: none; border: none;">
                                    🚪 Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4">
            @elseif(auth()->check() && auth()->user()->role == 'verifikator_adm')
            <!-- Sidebar untuk Verifikator -->
            <div class="col-md-3 col-lg-2 sidebar-custom">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('verifikator.dashboard') ? 'active' : '' }}" 
                               href="{{ route('verifikator.dashboard') }}">
                                🔍 Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('verifikator.data-pendaftar') ? 'active' : '' }}" 
                               href="{{ route('verifikator.data-pendaftar') }}">
                                👥 Data Pendaftar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('verifikator.pembayaran') ? 'active' : '' }}" 
                               href="{{ route('verifikator.pembayaran') }}">
                                💰 Verifikasi Pembayaran
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link text-start w-100" style="background: none; border: none;">
                                    🚪 Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4">
            @elseif(auth()->check() && in_array(auth()->user()->role, ['kepsek','manajemen']))
            <!-- Sidebar untuk Manajemen -->
            <div class="col-md-3 col-lg-2 sidebar-custom">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('manajemen.dashboard') ? 'active' : '' }}" 
                               href="{{ route('manajemen.dashboard') }}">
                                📈 Dashboard Manajemen
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link text-start w-100" style="background: none; border: none;">
                                    🚪 Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4">
            @elseif(auth()->check() && auth()->user()->role == 'pendaftar')
            <!-- Sidebar untuk Pendaftar -->
            <div class="col-md-3 col-lg-2 sidebar-custom">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftar.dashboard') ? 'active' : '' }}" 
                               href="{{ route('pendaftar.dashboard') }}">
                                📊 Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftar.form') ? 'active' : '' }}" 
                               href="{{ route('pendaftar.form') }}">
                                📝 Form Pendaftaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftar.status') ? 'active' : '' }}" 
                               href="{{ route('pendaftar.status') }}">
                                📄 Unggah Dokumen
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftar.pembayaran') ? 'active' : '' }}" 
                               href="{{ route('pendaftar.pembayaran') }}">
                                💰 Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                📈 Lihat Status
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link text-start w-100" style="background: none; border: none;">
                                    🚪 Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4">
            @else
            <div class="col-12 px-4 py-4">
            @endif
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ✅ {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ❌ {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>