<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PPDB Online - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --success: #4ade80;
            --warning: #fbbf24;
            --danger: #f87171;
            --light: #f8fafc;
            --white: #ffffff;
            --dark: #1e293b;
            --gray: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .bg-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .particle {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .top-navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 70px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            animation: slideDown 0.6s ease-out;
        }
        
        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .main-container {
            display: flex;
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            animation: fadeIn 0.8s ease-out 0.2s both;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sidebar {
            width: 280px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.2);
            padding: 32px 0;
            overflow-y: auto;
            animation: slideInLeft 0.6s ease-out 0.3s both;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-content {
            flex: 1;
        }
        
        .sidebar-footer {
            margin-top: auto;
            padding: 20px;
            margin: 0 20px 20px 20px;
            background: rgba(248, 250, 252, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .sidebar-section {
            margin-bottom: 32px;
        }
        
        .sidebar-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 24px 12px;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 16px 24px;
            margin: 4px 16px;
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        
        .sidebar-item:hover::before {
            left: 100%;
        }
        
        .sidebar-item:hover,
        .sidebar-item.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            transform: translateX(8px) scale(1.02);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .sidebar-icon {
            width: 20px;
            margin-right: 12px;
            font-size: 16px;
        }
        
        .content-area {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
            animation: slideInRight 0.6s ease-out 0.4s both;
        }
        
        @keyframes slideInRight {
            from { transform: translateX(50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .card-modern {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 32px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .card-modern:hover::before {
            transform: scaleX(1);
        }
        
        .card-modern:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        
        .stat-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
            opacity: 0;
        }
        
        .stat-card:hover::after {
            animation: shimmer 1.5s ease-in-out;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); opacity: 0; }
        }
        
        .stat-card.primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-12px) rotate(2deg);
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.3);
        }

        .btn-modern {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-modern:hover::before {
            left: 100%;
        }
        
        .btn-modern:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-modern:active {
            transform: translateY(-1px) scale(1.02);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }
        
        .user-profile:hover {
            transform: scale(1.05);
        }
        
        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .user-avatar::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
            opacity: 0;
        }
        
        .user-avatar:hover::before {
            animation: shimmer 1s ease-in-out;
        }

        .search-box {
            position: relative;
            width: 320px;
        }
        
        .search-input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 25px;
            font-size: 14px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: scale(1.02);
        }

        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(102, 126, 234, 0); }
            100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
        }
        
        .stagger-item {
            animation: slideInUp 0.6s ease-out both;
        }
        
        .stagger-item:nth-child(1) { animation-delay: 0.1s; }
        .stagger-item:nth-child(2) { animation-delay: 0.2s; }
        .stagger-item:nth-child(3) { animation-delay: 0.3s; }
        .stagger-item:nth-child(4) { animation-delay: 0.4s; }
        
        @keyframes slideInUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .main-container { flex-direction: column; }
            .sidebar { width: 100%; }
            .content-area { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="bg-particles">
        <div class="particle" style="left: 10%; top: 20%; width: 4px; height: 4px; animation-delay: 0s;"></div>
        <div class="particle" style="left: 20%; top: 80%; width: 6px; height: 6px; animation-delay: 1s;"></div>
        <div class="particle" style="left: 60%; top: 30%; width: 3px; height: 3px; animation-delay: 2s;"></div>
        <div class="particle" style="left: 80%; top: 70%; width: 5px; height: 5px; animation-delay: 3s;"></div>
        <div class="particle" style="left: 30%; top: 10%; width: 4px; height: 4px; animation-delay: 4s;"></div>
        <div class="particle" style="left: 70%; top: 90%; width: 6px; height: 6px; animation-delay: 5s;"></div>
    </div>

    <!-- Top Navigation -->
    <div class="top-navbar">
        <div style="display: flex; align-items: center;">
            <div style="display: flex; align-items: center; margin-right: 24px;">
                <div style="width: 32px; height: 32px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                    <span style="color: white; font-weight: 700; font-size: 16px;">P</span>
                </div>
                <span style="font-weight: 700; font-size: 18px; color: var(--dark);">PPDB Online</span>
            </div>
            
            @auth
            <div class="search-box">
                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--gray);">🔍</span>
                <input type="text" class="search-input" placeholder="Search..." />
            </div>
            @endauth
        </div>
        
        <div style="display: flex; align-items: center; gap: 12px;">
            @auth
                <button style="background: transparent; border: 1px solid rgba(102, 126, 234, 0.3); border-radius: 8px; padding: 8px 12px; cursor: pointer;">📧</button>
                <button style="background: transparent; border: 1px solid rgba(102, 126, 234, 0.3); border-radius: 8px; padding: 8px 12px; cursor: pointer;">🔔</button>
                
                <div class="user-profile">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-weight: 600; color: var(--dark); font-size: 14px;">{{ auth()->user()->name ?? 'User' }}</div>
                        <div style="font-size: 12px; color: var(--gray);">{{ auth()->user()->role }}</div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" style="background: transparent; border: 1px solid rgba(102, 126, 234, 0.3); border-radius: 8px; padding: 12px 20px; text-decoration: none; color: var(--dark);">Login</a>
                <a href="{{ route('register') }}" class="btn-modern">Daftar</a>
            @endauth
        </div>
    </div>

    <!-- Main Container -->
    <div class="main-container">
        @if(auth()->check() && auth()->user()->role == 'admin')
        <div class="sidebar">
            <div class="sidebar-content">
                <div class="sidebar-section">
                    <div class="sidebar-title">Menu</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="sidebar-icon">📊</span>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.data-pendaftar') }}" class="sidebar-item {{ request()->routeIs('admin.data-pendaftar') ? 'active' : '' }}">
                        <span class="sidebar-icon">👥</span>
                        Data Pendaftar
                    </a>
                    <a href="{{ route('admin.master-jurusan') }}" class="sidebar-item {{ request()->routeIs('admin.master-jurusan') ? 'active' : '' }}">
                        <span class="sidebar-icon">🎯</span>
                        Master Jurusan
                    </a>
                    <a href="{{ route('admin.master-gelombang') }}" class="sidebar-item {{ request()->routeIs('admin.master-gelombang') ? 'active' : '' }}">
                        <span class="sidebar-icon">📅</span>
                        Gelombang
                    </a>
                    <a href="{{ route('admin.laporan') }}" class="sidebar-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                        <span class="sidebar-icon">📈</span>
                        Laporan
                    </a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-title">General</div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="sidebar-item" style="background: none; border: none; width: 100%; text-align: left;">
                            <span class="sidebar-icon">🚪</span>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
            <div class="sidebar-footer">
                <div style="font-weight: 600; margin-bottom: 8px; color: var(--primary);">🏫 SMK Bakti Nusantara</div>
                <div style="font-size: 11px; opacity: 0.8; margin-bottom: 4px;">📞 (022) 123-4567</div>
                <div style="font-size: 11px; opacity: 0.8; margin-bottom: 8px;">📧 info@ppdb.sch.id</div>
                <div style="font-size: 10px; opacity: 0.6;">© {{ date('Y') }} PPDB Online</div>
            </div>
        </div>
        <div class="content-area">
        @elseif(auth()->check() && auth()->user()->role == 'pendaftar')
        <div class="sidebar">
            <div class="sidebar-content">
                <div class="sidebar-section">
                    <div class="sidebar-title">Menu</div>
                    <a href="{{ route('pendaftar.dashboard') }}" class="sidebar-item {{ request()->routeIs('pendaftar.dashboard') ? 'active' : '' }}">
                        <span class="sidebar-icon">📊</span>
                        Dashboard
                    </a>
                    <a href="{{ route('pendaftar.form') }}" class="sidebar-item {{ request()->routeIs('pendaftar.form') ? 'active' : '' }}">
                        <span class="sidebar-icon">📝</span>
                        Form Pendaftaran
                    </a>
                    <a href="{{ route('pendaftar.status') }}" class="sidebar-item {{ request()->routeIs('pendaftar.status') ? 'active' : '' }}">
                        <span class="sidebar-icon">📄</span>
                        Unggah Dokumen
                    </a>
                    <a href="{{ route('pendaftar.pembayaran') }}" class="sidebar-item {{ request()->routeIs('pendaftar.pembayaran') ? 'active' : '' }}">
                        <span class="sidebar-icon">💰</span>
                        Pembayaran
                    </a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-title">General</div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="sidebar-item" style="background: none; border: none; width: 100%; text-align: left;">
                            <span class="sidebar-icon">🚪</span>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
            <div class="sidebar-footer">
                <div style="font-weight: 600; margin-bottom: 8px; color: var(--primary);">🏫 SMK Bakti Nusantara</div>
                <div style="font-size: 11px; opacity: 0.8; margin-bottom: 4px;">📞 (022) 123-4567</div>
                <div style="font-size: 11px; opacity: 0.8; margin-bottom: 8px;">📧 info@ppdb.sch.id</div>
                <div style="font-size: 10px; opacity: 0.6;">© {{ date('Y') }} PPDB Online</div>
            </div>
        </div>
        <div class="content-area">
        @else
        <div class="content-area" style="margin-left: 0;">
        @endif
            @if(session('success'))
                <div style="background: rgba(74, 222, 128, 0.1); border: 1px solid rgba(74, 222, 128, 0.3); border-radius: 12px; padding: 16px; margin-bottom: 24px; color: #059669;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: rgba(248, 113, 113, 0.1); border: 1px solid rgba(248, 113, 113, 0.3); border-radius: 12px; padding: 16px; margin-bottom: 24px; color: #dc2626;">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @yield('content')
            
            <!-- Main Footer -->
            <footer style="margin-top: 60px; padding: 40px 0; background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); border-radius: 20px 20px 0 0; border-top: 1px solid rgba(255,255,255,0.2);">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 32px; margin-bottom: 32px;">
                    <div>
                        <div style="display: flex; align-items: center; margin-bottom: 16px;">
                            <div style="width: 32px; height: 32px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                                <span style="color: white; font-weight: 700; font-size: 16px;">P</span>
                            </div>
                            <span style="font-weight: 700; font-size: 18px; color: var(--dark);">PPDB Online</span>
                        </div>
                        <p style="color: var(--gray); font-size: 14px; line-height: 1.6; margin: 0;">Sistem Penerimaan Peserta Didik Baru online yang modern, aman, dan mudah digunakan untuk SMK Bakti Nusantara.</p>
                    </div>
                    
                    <div>
                        <h4 style="color: var(--dark); font-size: 16px; font-weight: 600; margin-bottom: 16px;">Kontak</h4>
                        <div style="color: var(--gray); font-size: 14px; line-height: 1.8;">
                            <div style="margin-bottom: 8px;">🏫 SMK Bakti Nusantara</div>
                            <div style="margin-bottom: 8px;">📍 Jl. Pendidikan No. 123, Bandung</div>
                            <div style="margin-bottom: 8px;">📞 (022) 123-4567</div>
                            <div style="margin-bottom: 8px;">📧 info@ppdb.sch.id</div>
                            <div>🌐 www.smkbaktinus.sch.id</div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 style="color: var(--dark); font-size: 16px; font-weight: 600; margin-bottom: 16px;">Jam Operasional</h4>
                        <div style="color: var(--gray); font-size: 14px; line-height: 1.8;">
                            <div style="margin-bottom: 8px;">🕰️ Senin - Jumat: 08:00 - 16:00</div>
                            <div style="margin-bottom: 8px;">🕰️ Sabtu: 08:00 - 12:00</div>
                            <div style="margin-bottom: 8px;">🚫 Minggu: Libur</div>
                            <div style="margin-top: 16px; padding: 12px; background: rgba(102, 126, 234, 0.1); border-radius: 8px; font-size: 13px;">
                                📞 <strong>Hotline PPDB:</strong><br>
                                24/7 selama masa pendaftaran
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="border-top: 1px solid rgba(102, 126, 234, 0.1); padding-top: 24px; text-align: center;">
                    <div style="color: var(--gray); font-size: 13px;">
                        © {{ date('Y') }} SMK Bakti Nusantara. All rights reserved. | Powered by PPDB Online System
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
</body>
</html>