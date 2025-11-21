<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - PPDB Online</title>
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

        .register-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .register-left {
            flex: 1;
            background: linear-gradient(135deg, #1e4d8b 0%, #3b8fd6 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-right {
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

        .benefits {
            background: rgba(255,255,255,0.1);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .benefits h3 {
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .benefits ul {
            list-style: none;
            padding: 0;
        }

        .benefits li {
            padding: 0.5rem 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .benefits li:before {
            content: "✓";
            color: #fdb515;
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .register-form {
            width: 100%;
        }

        .register-title {
            color: #1e4d8b;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .register-subtitle {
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

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .btn-register {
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

        .btn-register:hover {
            background: #e6a413;
            transform: translateY(-2px);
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

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
        }

        .login-link a {
            color: #3b8fd6;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            color: #1e4d8b;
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

        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
            }

            .register-left {
                padding: 2rem;
            }

            .register-right {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Bagian kiri dengan informasi PPDB -->
        <div class="register-left">
            <div class="logo-container">
                <div class="logo">🎓</div>
                <div class="logo-text">
                    <h1>PPDB ONLINE</h1>
                    <p>SMK Bakti Nusantara</p>
                </div>
            </div>

            <div class="welcome-text">
                <h2>Bergabunglah dengan Kami</h2>
                <p>Daftarkan diri Anda untuk memulai perjalanan pendidikan yang berkualitas di SMK Bakti Nusantara.</p>
            </div>

            <div class="benefits">
                <h3>Keuntungan Mendaftar:</h3>
                <ul>
                    <li>Pendaftaran online 24/7</li>
                    <li>Pantau status real-time</li>
                    <li>Upload dokumen digital</li>
                    <li>Notifikasi otomatis</li>
                    <li>Proses cepat dan mudah</li>
                </ul>
            </div>
        </div>

        <!-- Bagian kanan dengan form register -->
        <div class="register-right">
            <div class="register-form">
                <h1 class="register-title">Daftar Akun</h1>
                <p class="register-subtitle">Buat akun baru untuk memulai pendaftaran PPDB</p>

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

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama') }}" required 
                               placeholder="Masukkan nama lengkap">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required 
                                   placeholder="Masukkan email" style="flex: 1;">
                            <button type="button" id="sendOtpBtn" class="btn-register" style="width: auto; padding: 1rem 1.5rem; margin: 0;">Kirim OTP</button>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group" id="otpGroup">
                        <label for="otp" class="form-label">Kode OTP <span style="color: red;">*</span></label>
                        <input type="text" class="form-control @error('otp') is-invalid @enderror" 
                               id="otp" name="otp" maxlength="6" required
                               placeholder="Masukkan 6 digit kode OTP">
                        <small id="otpStatus" style="color: #666; font-size: 0.85rem;">Klik "Kirim OTP" untuk mendapatkan kode verifikasi</small>
                        @error('otp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="hp" class="form-label">Nomor HP</label>
                        <input type="text" class="form-control @error('hp') is-invalid @enderror" 
                               id="hp" name="hp" value="{{ old('hp') }}" required 
                               placeholder="Masukkan nomor HP">
                        @error('hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" required 
                                  placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kota" class="form-label">Kota/Kabupaten</label>
                        <select class="form-control @error('kota') is-invalid @enderror" 
                                id="kota" name="kota" required>
                            <option value="">Pilih Kota/Kabupaten</option>
                            <option value="Bandung" {{ old('kota') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                            <option value="Cimahi" {{ old('kota') == 'Cimahi' ? 'selected' : '' }}>Cimahi</option>
                            <option value="Bandung Barat" {{ old('kota') == 'Bandung Barat' ? 'selected' : '' }}>Bandung Barat</option>
                            <option value="Sumedang" {{ old('kota') == 'Sumedang' ? 'selected' : '' }}>Sumedang</option>
                            <option value="Garut" {{ old('kota') == 'Garut' ? 'selected' : '' }}>Garut</option>
                            <option value="Tasikmalaya" {{ old('kota') == 'Tasikmalaya' ? 'selected' : '' }}>Tasikmalaya</option>
                            <option value="Lainnya" {{ old('kota') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required 
                               placeholder="Masukkan password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" required 
                               placeholder="Konfirmasi password">
                    </div>

                    <button type="submit" class="btn-register" id="registerBtn" disabled>
                        Daftar Sekarang
                    </button>
                </form>

                <div class="login-link">
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
                </div>

                <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const sendOtpBtn = document.getElementById('sendOtpBtn');
            const otpGroup = document.getElementById('otpGroup');
            const otpInput = document.getElementById('otp');
            const registerBtn = document.getElementById('registerBtn');
            
            let otpVerified = false;
            
            sendOtpBtn.addEventListener('click', function() {
                const email = emailInput.value;
                if (!email) {
                    alert('Masukkan email terlebih dahulu');
                    return;
                }
                
                // Validate email format
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    alert('Format email tidak valid');
                    return;
                }
                
                sendOtpBtn.disabled = true;
                sendOtpBtn.textContent = 'Mengirim...';
                
                console.log('Sending OTP to:', email);
                
                // Create form data
                const formData = new FormData();
                formData.append('email', email);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                
                fetch('{{ route('send-otp') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);
                    
                    // Handle both success and error responses
                    return response.json().then(data => {
                        return { status: response.status, data: data };
                    });
                })
                .then(result => {
                    console.log('Full response:', result);
                    const { status, data } = result;
                    
                    if (status === 200 && data.success) {
                        emailInput.readOnly = true;
                        sendOtpBtn.textContent = 'OTP Terkirim';
                        sendOtpBtn.style.background = '#28a745';
                        document.getElementById('otpStatus').textContent = 'Kode OTP telah dikirim ke email Anda. Berlaku selama 10 menit.';
                        document.getElementById('otpStatus').style.color = '#28a745';
                        
                        // Show OTP for testing
                        if (data.otp_for_testing) {
                            alert(data.message + '\n\nKode OTP untuk testing: ' + data.otp_for_testing);
                        } else {
                            alert(data.message);
                        }
                        
                        // Start countdown timer
                        let countdown = 600; // 10 minutes
                        const timer = setInterval(() => {
                            const minutes = Math.floor(countdown / 60);
                            const seconds = countdown % 60;
                            document.getElementById('otpStatus').textContent = 
                                `Kode OTP berlaku selama ${minutes}:${seconds.toString().padStart(2, '0')} lagi`;
                            countdown--;
                            
                            if (countdown < 0) {
                                clearInterval(timer);
                                document.getElementById('otpStatus').textContent = 'Kode OTP sudah expired. Silakan kirim ulang.';
                                document.getElementById('otpStatus').style.color = '#dc3545';
                                sendOtpBtn.disabled = false;
                                sendOtpBtn.textContent = 'Kirim Ulang OTP';
                                sendOtpBtn.style.background = '#fdb515';
                            }
                        }, 1000);
                    } else {
                        // Handle error responses (422, 500, etc.)
                        const errorMessage = data.message || 'Terjadi kesalahan tidak diketahui';
                        alert('Error (' + status + '): ' + errorMessage);
                        sendOtpBtn.disabled = false;
                        sendOtpBtn.textContent = 'Kirim OTP';
                        sendOtpBtn.style.background = '#fdb515';
                    }
                })
                .catch(error => {
                    console.error('Network error:', error);
                    alert('Terjadi kesalahan jaringan: ' + error.message);
                    sendOtpBtn.disabled = false;
                    sendOtpBtn.textContent = 'Kirim OTP';
                    sendOtpBtn.style.background = '#fdb515';
                });
            });
            
            otpInput.addEventListener('input', function() {
                if (this.value.length === 6) {
                    // Verify OTP
                    const formData = new FormData();
                    formData.append('email', emailInput.value);
                    formData.append('otp', this.value);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                    
                    fetch('{{ route('verify-otp') }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            otpVerified = true;
                            registerBtn.disabled = false;
                            registerBtn.style.background = '#28a745';
                            registerBtn.textContent = 'Daftar Sekarang ✓';
                            otpInput.style.borderColor = '#28a745';
                            otpInput.readOnly = true;
                            
                            // Show success message
                            const successMsg = document.createElement('small');
                            successMsg.style.color = '#28a745';
                            successMsg.textContent = '✓ OTP berhasil diverifikasi';
                            otpInput.parentNode.appendChild(successMsg);
                        } else {
                            otpVerified = false;
                            registerBtn.disabled = true;
                            otpInput.style.borderColor = '#dc3545';
                            otpInput.value = '';
                            alert(data.message);
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>