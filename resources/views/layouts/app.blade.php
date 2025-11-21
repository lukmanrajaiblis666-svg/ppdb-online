<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        
        body {
            padding-top: 76px;
        }
        
        .main-content {
            transition: margin-left 0.3s ease;
        }

        .card-custom {
            background: var(--white);
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom:hover {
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
        }

        .sidebar-custom {
            background: linear-gradient(180deg, var(--primary-blue), var(--dark-blue));
            color: white;
            min-height: 120vh;
            height: 140vh;
            border-radius: 0 20px 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1020;
            background-attachment: fixed;
            padding-top: 76px;
        }
        
        .sidebar-footer {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 210px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            font-size: 0.8rem;
            opacity: 0.9;
        }
        
        .sidebar-nav {
            padding-bottom: 200px;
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
        
        /* Fix pagination button size */
        .pagination .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            min-width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
        }
        
        /* Action buttons styling */
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            margin: 0 2px;
        }
        
        /* Responsive sidebar */
        @media (max-width: 768px) {
            .sidebar-custom {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar-custom.show {
                transform: translateX(0);
            }
            
            .col-md-9.col-lg-10 {
                margin-left: 0 !important;
            }
        }
        
        /* Sidebar toggle button for mobile */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 90px;
            left: 20px;
            z-index: 1030;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        }
        
        @media (max-width: 768px) {
            .sidebar-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
                <img src="{{ asset('images/baknus.png') }}" alt="Logo Sekolah"
                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; margin-right: 10px; border: 2px solid rgba(255,255,255,0.3);">
                PPDB Online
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
                                    Halo, <strong>{{ auth()->user()->name }}</strong>
                                    <span class="badge badge-custom ms-2">{{ auth()->user()->role }}</span>
                                </span>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-logout">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm ms-2">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <!-- Sidebar Toggle Button for Mobile -->
        @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'keuangan', 'verifikator_adm', 'kepsek', 'manajemen', 'pendaftar']))
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            ☰
        </button>
        @endif
        
        <div class="row">
            @if(auth()->check() && auth()->user()->role == 'admin')
            <!-- Sidebar untuk Admin -->
            <div class="col-md-3 col-lg-2 sidebar-custom" id="sidebar">
                <div class="position-sticky pt-3 sidebar-nav" style="top: 90px;">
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
                            <a class="nav-link {{ request()->routeIs('admin.master-data') ? 'active' : '' }}"
                               href="{{ route('admin.master-data') }}">
                                ⚙️ Master Data
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.keputusan-penerimaan') ? 'active' : '' }}"
                               href="{{ route('admin.keputusan-penerimaan') }}">
                                ✅ Keputusan Penerimaan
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
                
                <div class="sidebar-footer">
                    <div class="mb-2">🏫 <strong>SMK Bakti Nusantara</strong></div>
                    <div class="mb-1">📞 (022) 123-4567</div>
                    <div class="mb-1">📧 info@ppdb.sch.id</div>
                    <div class="mb-2">🌐 www.smkbaktinus.sch.id</div>
                    <hr style="border-color: rgba(255,255,255,0.3); margin: 10px 0;">
                    <div style="font-size: 0.7rem;">© {{ date('Y') }} PPDB Online</div>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 px-4 py-4" style="margin-left: 250px;">
            @elseif(auth()->check() && auth()->user()->role == 'keuangan')
            <!-- Sidebar untuk Keuangan -->
            <div class="col-md-3 col-lg-2 sidebar-custom" id="sidebar">
                <div class="position-sticky pt-3 sidebar-nav">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('keuangan.dashboard') ? 'active' : '' }}"
                               href="{{ route('keuangan.dashboard') }}">
                                💰 Dashboard Keuangan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('keuangan.verifikasi-pembayaran') ? 'active' : '' }}"
                               href="{{ route('keuangan.verifikasi-pembayaran') }}">
                                ✅ Verifikasi Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('keuangan.rekap-keuangan') ? 'active' : '' }}"
                               href="{{ route('keuangan.rekap-keuangan') }}">
                                📊 Rekap Keuangan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('keuangan.data-pendaftar') ? 'active' : '' }}"
                               href="{{ route('keuangan.data-pendaftar') }}">
                                👥 Semua Data Pendaftar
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
                
                <div class="sidebar-footer">
                    <div class="mb-2">🏫 <strong>SMK Bakti Nusantara</strong></div>
                    <div class="mb-1">📞 (022) 123-4567</div>
                    <div class="mb-1">📧 info@ppdb.sch.id</div>
                    <div class="mb-2">🌐 www.smkbaktinus.sch.id</div>
                    <hr style="border-color: rgba(255,255,255,0.3); margin: 10px 0;">
                    <div style="font-size: 0.7rem;">© {{ date('Y') }} PPDB Online</div>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4" style="margin-left: 250px;">
            @elseif(auth()->check() && auth()->user()->role == 'verifikator_adm')
            <!-- Sidebar untuk Verifikator -->
            <div class="col-md-3 col-lg-2 sidebar-custom" id="sidebar">
                <div class="position-sticky pt-3 sidebar-nav">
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
                                💰 Konfirmasi Pembayaran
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
                
                <div class="sidebar-footer">
                    <div class="mb-2">🏫 <strong>SMK Bakti Nusantara</strong></div>
                    <div class="mb-1">📞 (022) 123-4567</div>
                    <div class="mb-1">📧 info@ppdb.sch.id</div>
                    <div class="mb-2">🌐 www.smkbaktinus.sch.id</div>
                    <hr style="border-color: rgba(255,255,255,0.3); margin: 10px 0;">
                    <div style="font-size: 0.7rem;">© {{ date('Y') }} PPDB Online</div>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4" style="margin-left: 250px;">
            @elseif(auth()->check() && in_array(auth()->user()->role, ['kepsek','manajemen']))
            <!-- Sidebar untuk Manajemen -->
            <div class="col-md-3 col-lg-2 sidebar-custom" id="sidebar">
                <div class="position-sticky pt-3 sidebar-nav">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('manajemen.dashboard') ? 'active' : '' }}"
                               href="{{ route('manajemen.dashboard') }}">
                                📈 Dashboard Manajemen
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('manajemen.data-pendaftar') ? 'active' : '' }}"
                               href="{{ route('manajemen.data-pendaftar') }}">
                                👥 Data Pendaftar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('manajemen.analisis-domisili') ? 'active' : '' }}"
                               href="{{ route('manajemen.analisis-domisili') }}">
                                🗺️ Analisis Domisili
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
                
                <div class="sidebar-footer">
                    <div class="mb-2">🏫 <strong>SMK Bakti Nusantara</strong></div>
                    <div class="mb-1">📞 (022) 123-4567</div>
                    <div class="mb-1">📧 info@ppdb.sch.id</div>
                    <div class="mb-2">🌐 www.smkbaktinus.sch.id</div>
                    <hr style="border-color: rgba(255,255,255,0.3); margin: 10px 0;">
                    <div style="font-size: 0.7rem;">© {{ date('Y') }} PPDB Online</div>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4" style="margin-left: 250px;">
            @elseif(auth()->check() && auth()->user()->role == 'pendaftar')
            <!-- Sidebar untuk Pendaftar -->
            <div class="col-md-3 col-lg-2 sidebar-custom" id="sidebar">
                <div class="position-sticky pt-3 sidebar-nav">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pendaftar.dashboard') ? 'active' : '' }}"
                               href="{{ route('pendaftar.dashboard') }}">
                                📊 Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            @php
                                $pendaftar = \App\Models\Pendaftar::where('user_id', auth()->id())->first();
                            @endphp
                            <a class="nav-link {{ request()->routeIs('pendaftar.form') ? 'active' : '' }}"
                               href="{{ route('pendaftar.form') }}">
                                @if($pendaftar)
                                    ✏️ Edit Data
                                @else
                                    📝 Form Pendaftaran
                                @endif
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
                
                <div class="sidebar-footer">
                    <div class="mb-2">🏫 <strong>SMK Bakti Nusantara</strong></div>
                    <div class="mb-1">📞 (022) 123-4567</div>
                    <div class="mb-1">📧 info@ppdb.sch.id</div>
                    <div class="mb-2">🌐 www.smkbaktinus.sch.id</div>
                    <hr style="border-color: rgba(255,255,255,0.3); margin: 10px 0;">
                    <div style="font-size: 0.7rem;">© {{ date('Y') }} PPDB Online</div>
                </div>
            </div>
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4" style="margin-left: 250px;">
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('.sidebar-toggle');
            
            if (sidebar && toggleBtn && window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
