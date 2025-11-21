<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SPMB Jawa Barat 2025</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: linear-gradient(135deg, #1e5ba8 0%, #3b8fd6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #1e4d8b 0%, #3b8fd6 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right {
            flex: 1.2;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #1e4d8b;
            font-size: 1.5rem;
        }

        .logo-text h1 {
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .logo-text p {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .welcome-text {
            margin-bottom: 2rem;
        }

        .welcome-text h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .welcome-text p {
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.9;
        }

        .role-selection {
            margin-bottom: 2rem;
        }

        .role-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .role-btn {
            flex: 1;
            padding: 1rem;
            border: 2px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            font-weight: 600;
            color: white;
        }

        .role-btn.active {
            border-color: white;
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .role-info {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .login-form {
            width: 100%;
        }

        .login-title {
            color: #1e4d8b;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b8fd6;
        }

        .btn-login {
            width: 100%;
            background: #fdb515;
            color: #1e4d8b;
            border: none;
            padding: 1rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }

        .btn-login:hover {
            background: #e6a413;
            transform: translateY(-2px);
        }

        .demo-accounts {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 2rem;
        }

        .demo-accounts h4 {
            color: #1e4d8b;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .demo-account {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color 0.3s;
            border-radius: 5px;
        }

        .demo-account:hover {
            background: #e9ecef;
        }

        .demo-account:last-child {
            border-bottom: none;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #3b8fd6;
            text-decoration: none;
            margin-top: 2rem;
            font-weight: 600;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #1e4d8b;
        }

        .version {
            text-align: center;
            color: #999;
            margin-top: 2rem;
            font-size: 0.85rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-danger {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #efe;
            color: #363;
            border: 1px solid #cfc;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
        }

        .form-check-label {
            color: #666;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                padding: 2rem;
            }

            .login-right {
                padding: 2rem;
            }

            .role-buttons {
                flex-direction: column;
            }

            .demo-account {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Bagian kiri dengan informasi SPMB -->
        <div class="login-left">
            <div class="logo-container">
                <div class="logo">📚</div>
                <div class="logo-text">
                    <h1>SPMB BAKNUS 666</h1>
                    <p>Jawa Barat 2025</p>
                </div>
            </div>

            <div class="welcome-text">
                <h2>Selamat Datang</h2>
                <p>Sistem Penerimaan Murid Baru Smk Bakti Nusantara 666 2025 memberikan kemudahan akses pendidikan berkualitas untuk semua.</p>
            </div>

            <div class="role-selection">
                <h3 style="margin-bottom: 1rem; color: white;">Pilih Jenis Akun:</h3>
                <div class="role-buttons">
                    <button type="button" class="role-btn active" data-role="admin">Administrator</button>
                    <button type="button" class="role-btn" data-role="siswa">Calon Siswa</button>
                    <button type="button" class="role-btn" data-role="manajemen">Manajemen</button>
                </div>

                <div class="role-info" id="role-info">
                    <strong>Administrator:</strong> Mengelola sistem pendaftaran, verifikasi data, dan pengaturan sistem.
                </div>
            </div>
        </div>

        <!-- Bagian kanan dengan form login -->
        <div class="login-right">
            <div class="login-form">
                <h1 class="login-title">Login</h1>
                <p class="login-subtitle">Selamat datang di aplikasi PPDB Smk Bakti Nusantara 666 2025</p>

                <!-- Menampilkan pesan error/success -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <input type="hidden" name="role" id="role-input" value="admin">

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus placeholder="Masukkan email">
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" placeholder="Masukkan password">
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Ingat Saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Login
                    </button>
                </form>

                <div class="demo-accounts">
                    <h4>Akun Demo (Klik untuk login otomatis):</h4>
                    <div class="demo-account" onclick="fillDemo('admin@ppdb.sch.id', 'password', 'admin')">
                        <span><strong>Admin:</strong> admin@ppdb.sch.id</span>
                        <span>Kelola sistem & data master</span>
                    </div>
                    <div class="demo-account" onclick="fillDemo('verifikator@ppdb.sch.id', 'password', 'admin')">
                        <span><strong>Verifikator:</strong> verifikator@ppdb.sch.id</span>
                        <span>Verifikasi data pendaftar</span>
                    </div>
                    <div class="demo-account" onclick="fillDemo('keuangan@ppdb.sch.id', 'password', 'admin')">
                        <span><strong>Keuangan:</strong> keuangan@ppdb.sch.id</span>
                        <span>Verifikasi pembayaran</span>
                    </div>
                    <div class="demo-account" onclick="fillDemo('kepsek@ppdb.sch.id', 'password', 'manajemen')">
                        <span><strong>Kepala Sekolah:</strong> kepsek@ppdb.sch.id</span>
                        <span>Monitoring & laporan</span>
                    </div>
                    <div class="demo-account" onclick="fillDemo('siswa@ppdb.sch.id', 'password', 'siswa')">
                        <span><strong>Calon Siswa:</strong> siswa@ppdb.sch.id</span>
                        <span>Daftar & cek status</span>
                    </div>
                </div>

                <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>

                <div class="version">
                    SPMB Jawa Barat 2025 v1.0
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk mengubah role
        document.querySelectorAll('.role-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Hapus active class dari semua button
                document.querySelectorAll('.role-btn').forEach(btn => {
                    btn.classList.remove('active');
                });

                // Tambah active class ke button yang diklik
                this.classList.add('active');

                const role = this.getAttribute('data-role');
                document.getElementById('role-input').value = role;

                // Update informasi role
                const roleInfo = document.getElementById('role-info');
                switch(role) {
                    case 'admin':
                        roleInfo.innerHTML = '<strong>Administrator:</strong> Mengelola sistem pendaftaran, verifikasi data, dan pengaturan sistem.';
                        break;
                    case 'siswa':
                        roleInfo.innerHTML = '<strong>Calon Siswa:</strong> Melakukan pendaftaran, mengunggah dokumen, dan memantau status pendaftaran.';
                        break;
                    case 'manajemen':
                        roleInfo.innerHTML = '<strong>Manajemen:</strong> Melihat laporan, statistik, dan monitoring proses penerimaan murid baru.';
                        break;
                }
            });
        });

        // Fungsi untuk mengisi demo account
        function fillDemo(email, password, role) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            document.getElementById('role-input').value = role;

            // Update UI role buttons
            document.querySelectorAll('.role-btn').forEach(btn => {
                btn.classList.remove('active');
                if(btn.getAttribute('data-role') === role) {
                    btn.classList.add('active');
                }
            });

            // Update role info
            const roleInfo = document.getElementById('role-info');
            switch(role) {
                case 'admin':
                    roleInfo.innerHTML = '<strong>Administrator:</strong> Mengelola sistem pendaftaran, verifikasi data, dan pengaturan sistem.';
                    break;
                case 'siswa':
                    roleInfo.innerHTML = '<strong>Calon Siswa:</strong> Melakukan pendaftaran, mengunggah dokumen, dan memantau status pendaftaran.';
                    break;
                case 'manajemen':
                    roleInfo.innerHTML = '<strong>Manajemen:</strong> Melihat laporan, statistik, dan monitoring proses penerimaan murid baru.';
                    break;
            }

            // Auto submit form setelah 500ms
            setTimeout(() => {
                document.querySelector('form').submit();
            }, 500);
        }

        // Auto refresh CSRF token setiap 30 menit
        setInterval(function() {
            fetch('/refresh-csrf')
                .then(response => response.json())
                .then(data => {
                    if(data.token) {
                        document.querySelector('input[name="_token"]').value = data.token;
                    }
                })
                .catch(error => console.log('CSRF refresh failed'));
        }, 30 * 60 * 1000);
    </script>
</body>
</html>
