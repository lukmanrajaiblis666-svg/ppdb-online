@extends('layouts.app')

@section('title', 'PPDB Online - Selamat Datang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="welcome-banner-img text-center position-relative rounded shadow mb-5" 
             style="background-image: url('{{ asset('images/sekolah.jpeg') }}'); 
                    background-size: cover; 
                    background-position: center; 
                    min-height: 400px; 
                    display: flex; 
                    align-items: center; 
                    justify-content: center;">
            <!-- Overlay gelap untuk membuat teks lebih terbaca -->
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50 rounded"></div>
            
            <!-- Konten -->
            <div class="position-relative z-index-1 text-white p-4">
                <h1 class="display-4 fw-bold mb-4 text-white">🎓 PPDB Online</h1>
                <p class="lead mb-4">Sistem Penerimaan Peserta Didik Baru Tahun {{ date('Y') }}/{{ date('Y')+1 }}</p>
                
                @guest
                <div class="d-grid gap-2 d-md-flex justify-content-center">
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg me-md-3">
                        🔐 Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                        📝 Daftar Sekarang
                    </a>
                </div>
                @else
                <div class="d-grid gap-2 d-md-flex justify-content-center">
                    @if(auth()->user()->role == 'pendaftar')
                        <a href="{{ route('pendaftar.dashboard') }}" class="btn btn-light btn-lg">
                            📊 Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-lg">
                            📊 Dashboard Admin
                        </a>
                    @endif
                </div>
                @endguest
            </div>
        </div>

        <!-- Carousel -->
        <div id="ppdbCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#ppdbCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#ppdbCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#ppdbCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner rounded shadow">
                <div class="carousel-item active">
                    <img src="{{ asset('images/daftar.png') }}" class="d-block w-100" alt="Pendaftaran Online" style="height: 400px; object-fit: cover;">
                    <div class="carousel-caption">
                        <div class="bg-dark bg-opacity-50 rounded p-3 d-inline-block">
                            <h5>⚡ Pendaftaran Online</h5>
                            <p class="mb-2">Daftar kapan saja dan di mana saja tanpa harus datang ke sekolah</p>
                            <button class="btn btn-light btn-sm" onclick="openModal(0)">
                                📖 Baca Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/bahlil.jpeg') }}" class="d-block w-100" alt="Akses Mudah" style="height: 400px; object-fit: cover;">
                    <div class="carousel-caption">
                        <div class="bg-dark bg-opacity-50 rounded p-3 d-inline-block">
                            <h5>📱 Akses Mudah</h5>
                            <p class="mb-2">Pantau status pendaftaran secara real-time melalui smartphone atau komputer</p>
                            <button class="btn btn-light btn-sm" onclick="openModal(1)">
                                📖 Baca Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/images.jpeg') }}" class="d-block w-100" alt="Aman & Terpercaya" style="height: 400px; object-fit: cover;">
                    <div class="carousel-caption">
                        <div class="bg-dark bg-opacity-50 rounded p-3 d-inline-block">
                            <h5>🔒 Aman & Terpercaya</h5>
                            <p class="mb-2">Data Anda terlindungi dengan sistem keamanan terbaik</p>
                            <button class="btn btn-light btn-sm" onclick="openModal(2)">
                                📖 Baca Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#ppdbCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#ppdbCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- Info Jurusan -->
        <div class="card card-custom mt-5">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">🎯 Program Jurusan yang Tersedia</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $jurusans = [
                            ['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan Gim', 'icon' => '💻'],
                            ['kode' => 'DKV', 'nama' => 'Desain Komunikasi Visual', 'icon' => '🎨'],
                            ['kode' => 'ANM', 'nama' => 'Animasi', 'icon' => '🎬'],
                            ['kode' => 'PMR', 'nama' => 'Pemasaran', 'icon' => '📈'],
                            ['kode' => 'AKT', 'nama' => 'Akuntansi', 'icon' => '💰']
                        ];
                    @endphp
                    
                    @foreach($jurusans as $index => $jurusan)
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center p-3 border rounded jurusan-card" onclick="openJurusanModal({{ $index }})" style="cursor: pointer; transition: all 0.3s;">
                            <div class="me-3" style="font-size: 2rem;">
                                {{ $jurusan['icon'] }}
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold">{{ $jurusan['kode'] }}</h6>
                                <p class="mb-0 text-muted">{{ $jurusan['nama'] }}</p>
                            </div>
                            <div>
                                <span class="badge bg-primary">Lihat Detail →</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tentang Sekolah -->
        <div class="card card-custom mt-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">🏫 Tentang Sekolah</h4>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold mb-3">SMK Negeri 1 Bandung</h5>
                        <p class="text-muted mb-3">
                            Sekolah Menengah Kejuruan yang berkomitmen mencetak lulusan berkualitas, 
                            professional, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan ke jenjang lebih tinggi.
                        </p>
                        <button class="btn btn-success" onclick="openSchoolModal()">
                            📚 Baca Selengkapnya Tentang Sekolah
                        </button>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="school-stats">
                            <div class="mb-3">
                                <h3 class="text-success mb-0">25+</h3>
                                <small class="text-muted">Tahun Berpengalaman</small>
                            </div>
                            <div class="mb-3">
                                <h3 class="text-success mb-0">5</h3>
                                <small class="text-muted">Program Jurusan</small>
                            </div>
                            <div>
                                <h3 class="text-success mb-0">1000+</h3>
                                <small class="text-muted">Siswa Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Custom dengan Blur Background -->
<div id="customModal" class="custom-modal" style="display: none;">
    <div class="modal-backdrop-blur" onclick="closeModal()"></div>
    <div class="modal-content-custom">
        <div class="modal-header-custom">
            <h3 id="modalTitle"></h3>
            <button class="btn-close-custom" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body-custom">
            <img id="modalImage" src="" alt="" class="img-fluid rounded mb-3">
            <div id="modalText"></div>
        </div>
    </div>
</div>

<style>
.custom-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-backdrop-blur {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(10px);
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content-custom {
    position: relative;
    background: white;
    border-radius: 15px;
    max-width: 800px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header-custom {
    padding: 20px 30px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header-custom h3 {
    margin: 0;
    color: #333;
}

.btn-close-custom {
    background: none;
    border: none;
    font-size: 2rem;
    cursor: pointer;
    color: #999;
    transition: color 0.3s;
    padding: 0;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-close-custom:hover {
    color: #333;
}

.modal-body-custom {
    padding: 30px;
}

.modal-body-custom img {
    width: 100%;
    height: auto;
}

.modal-body-custom h5 {
    margin-top: 20px;
    margin-bottom: 15px;
    color: #0d6efd;
}

.modal-body-custom p {
    line-height: 1.8;
    color: #555;
}

.modal-body-custom ul {
    padding-left: 20px;
}

.modal-body-custom li {
    margin-bottom: 10px;
    line-height: 1.6;
}

.jurusan-card:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.school-stats h3 {
    font-weight: bold;
}
</style>

@push('scripts')
<script>
    // Data detail untuk setiap slide
    const modalData = [
        {
            title: '⚡ Pendaftaran Online',
            image: "{{ asset('images/daftar.png') }}",
            content: `
                <h5>Kemudahan Pendaftaran Online</h5>
                <p>Sistem PPDB Online kami memberikan kemudahan bagi calon peserta didik untuk mendaftar kapan saja dan di mana saja tanpa harus datang ke sekolah.</p>
                
                <h5>Keuntungan Pendaftaran Online:</h5>
                <ul>
                    <li><strong>Hemat Waktu:</strong> Tidak perlu mengantri di sekolah, pendaftaran bisa dilakukan dari rumah</li>
                    <li><strong>Fleksibel:</strong> Bisa diakses 24/7 selama periode pendaftaran berlangsung</li>
                    <li><strong>Mudah:</strong> Interface yang user-friendly dan panduan yang jelas di setiap langkah</li>
                    <li><strong>Cepat:</strong> Proses pendaftaran hanya membutuhkan waktu kurang dari 15 menit</li>
                    <li><strong>Paperless:</strong> Ramah lingkungan dengan mengurangi penggunaan kertas</li>
                </ul>
                
                <h5>Cara Mendaftar:</h5>
                <ol>
                    <li>Klik tombol "Daftar Sekarang" di halaman utama</li>
                    <li>Isi formulir pendaftaran dengan data yang lengkap dan benar</li>
                    <li>Upload dokumen yang diperlukan</li>
                    <li>Submit dan tunggu verifikasi dari admin</li>
                    <li>Pantau status pendaftaran Anda secara real-time</li>
                </ol>
            `
        },
        {
            title: '📱 Akses Mudah',
            image: "{{ asset('images/cepat.png') }}",
            content: `
                <h5>Akses Multi-Platform</h5>
                <p>Sistem PPDB Online kami dapat diakses melalui berbagai perangkat, baik smartphone, tablet, maupun komputer desktop. Anda bebas memilih perangkat yang paling nyaman untuk Anda.</p>
                
                <h5>Fitur Pemantauan Real-Time:</h5>
                <ul>
                    <li><strong>Dashboard Interaktif:</strong> Lihat status pendaftaran Anda dengan tampilan yang jelas dan mudah dipahami</li>
                    <li><strong>Notifikasi Instant:</strong> Dapatkan pemberitahuan langsung saat ada update pada status pendaftaran</li>
                    <li><strong>Riwayat Lengkap:</strong> Semua aktivitas pendaftaran tercatat dengan detail</li>
                    <li><strong>Responsive Design:</strong> Tampilan otomatis menyesuaikan dengan ukuran layar perangkat Anda</li>
                    <li><strong>Update Status:</strong> Informasi terkini tentang tahapan seleksi yang sedang berlangsung</li>
                </ul>
                
                <h5>Kompatibilitas:</h5>
                <p>✅ Android | ✅ iOS | ✅ Windows | ✅ MacOS | ✅ Linux</p>
                <p>Sistem kami kompatibel dengan semua browser modern seperti Chrome, Firefox, Safari, dan Edge.</p>
            `
        },
        {
            title: '🔒 Aman & Terpercaya',
            image: "{{ asset('images/aman.png') }}",
            content: `
                <h5>Keamanan Data Terjamin</h5>
                <p>Kami memahami betapa pentingnya keamanan data pribadi Anda. Oleh karena itu, sistem PPDB Online kami dilengkapi dengan teknologi keamanan terkini untuk melindungi informasi Anda.</p>
                
                <h5>Fitur Keamanan:</h5>
                <ul>
                    <li><strong>Enkripsi SSL:</strong> Semua data yang dikirim dilindungi dengan enkripsi tingkat tinggi</li>
                    <li><strong>Autentikasi Aman:</strong> Sistem login dengan verifikasi email dan password yang kuat</li>
                    <li><strong>Backup Otomatis:</strong> Data Anda di-backup secara berkala untuk mencegah kehilangan data</li>
                    <li><strong>Privasi Terjaga:</strong> Data pribadi tidak akan dibagikan kepada pihak ketiga tanpa izin</li>
                    <li><strong>Audit Trail:</strong> Setiap aktivitas tercatat untuk memastikan integritas sistem</li>
                </ul>
                
                <h5>Sertifikasi & Compliance:</h5>
                <p>Sistem kami mematuhi standar keamanan data nasional dan internasional. Tim IT kami secara rutin melakukan monitoring dan pemeliharaan sistem untuk memastikan keamanan optimal.</p>
                
                <h5>Dukungan Teknis:</h5>
                <p>Tim support kami siap membantu Anda 24/7 jika mengalami kendala atau memiliki pertanyaan seputar keamanan akun Anda.</p>
            `
        }
    ];

    // Data detail untuk setiap jurusan
    const jurusanData = [
        {
            title: '💻 PPLG - Pengembangan Perangkat Lunak dan Gim',
            image: "{{ asset('images/pplg.jpg') }}",
            content: `
                <h5>Deskripsi Program</h5>
                <p>Program keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) adalah jurusan yang mempelajari tentang pemrograman komputer, pengembangan aplikasi, dan pembuatan game. Lulusan PPLG siap menjadi programmer profesional yang kompeten.</p>
                
                <h5>Materi Pembelajaran:</h5>
                <ul>
                    <li><strong>Pemrograman Dasar:</strong> HTML, CSS, JavaScript, PHP</li>
                    <li><strong>Database:</strong> MySQL, PostgreSQL, MongoDB</li>
                    <li><strong>Framework:</strong> Laravel, React, Vue.js</li>
                    <li><strong>Mobile Development:</strong> Android Studio, Flutter</li>
                    <li><strong>Game Development:</strong> Unity, Unreal Engine</li>
                    <li><strong>Version Control:</strong> Git, GitHub</li>
                </ul>
                
                <h5>Prospek Karir:</h5>
                <ul>
                    <li>Web Developer</li>
                    <li>Mobile App Developer</li>
                    <li>Game Developer</li>
                    <li>Software Engineer</li>
                    <li>Full Stack Developer</li>
                    <li>Database Administrator</li>
                </ul>
                
                <h5>Fasilitas:</h5>
                <p>✅ Lab Komputer dengan PC High-End | ✅ Software Original | ✅ Server Development | ✅ Internet High-Speed</p>
            `
        },
        {
            title: '🎨 DKV - Desain Komunikasi Visual',
            image: "{{ asset('images/dkv.jpg') }}",
            content: `
                <h5>Deskripsi Program</h5>
                <p>Desain Komunikasi Visual (DKV) adalah jurusan yang mempelajari seni desain grafis, branding, advertising, dan komunikasi visual. Lulusan DKV mampu menciptakan karya desain yang menarik dan komunikatif.</p>
                
                <h5>Materi Pembelajaran:</h5>
                <ul>
                    <li><strong>Desain Grafis:</strong> Adobe Photoshop, Illustrator, InDesign</li>
                    <li><strong>Typography:</strong> Tipografi dan layout design</li>
                    <li><strong>Branding:</strong> Logo design, corporate identity</li>
                    <li><strong>Digital Imaging:</strong> Photo editing dan manipulation</li>
                    <li><strong>UI/UX Design:</strong> Figma, Adobe XD</li>
                    <li><strong>Packaging Design:</strong> Desain kemasan produk</li>
                </ul>
                
                <h5>Prospek Karir:</h5>
                <ul>
                    <li>Graphic Designer</li>
                    <li>UI/UX Designer</li>
                    <li>Brand Designer</li>
                    <li>Advertising Designer</li>
                    <li>Illustrator</li>
                    <li>Creative Director</li>
                </ul>
                
                <h5>Fasilitas:</h5>
                <p>✅ Mac Studio & iMac | ✅ Drawing Tablet Wacom | ✅ Adobe Creative Cloud | ✅ Studio Fotografi</p>
            `
        },
        {
            title: '🎬 ANM - Animasi',
            image: "{{ asset('images/animasi.jpg') }}",
            content: `
                <h5>Deskripsi Program</h5>
                <p>Jurusan Animasi mempelajari teknik pembuatan animasi 2D dan 3D, motion graphics, dan visual effects. Lulusan Animasi mampu berkarya di industri film, periklanan, dan multimedia.</p>
                
                <h5>Materi Pembelajaran:</h5>
                <ul>
                    <li><strong>2D Animation:</strong> Adobe Animate, Toon Boom</li>
                    <li><strong>3D Modeling:</strong> Blender, Maya, 3ds Max</li>
                    <li><strong>Motion Graphics:</strong> After Effects, Cinema 4D</li>
                    <li><strong>Character Design:</strong> Desain karakter dan storyboard</li>
                    <li><strong>Visual Effects:</strong> Compositing dan VFX</li>
                    <li><strong>Video Editing:</strong> Premiere Pro, DaVinci Resolve</li>
                </ul>
                
                <h5>Prospek Karir:</h5>
                <ul>
                    <li>2D/3D Animator</li>
                    <li>Motion Graphics Designer</li>
                    <li>VFX Artist</li>
                    <li>Character Designer</li>
                    <li>Storyboard Artist</li>
                    <li>Video Editor</li>
                </ul>
                
                <h5>Fasilitas:</h5>
                <p>✅ Workstation High-End | ✅ Render Farm | ✅ Motion Capture Studio | ✅ Green Screen Studio</p>
            `
        },
        {
            title: '📈 PMR - Pemasaran',
            image: "{{ asset('images/pemasaran.jpg') }}",
            content: `
                <h5>Deskripsi Program</h5>
                <p>Jurusan Pemasaran mempelajari strategi marketing, digital marketing, e-commerce, dan manajemen penjualan. Lulusan Pemasaran siap menjadi marketer profesional di era digital.</p>
                
                <h5>Materi Pembelajaran:</h5>
                <ul>
                    <li><strong>Marketing Strategy:</strong> Strategi pemasaran dan branding</li>
                    <li><strong>Digital Marketing:</strong> SEO, SEM, Social Media Marketing</li>
                    <li><strong>E-Commerce:</strong> Marketplace management, online store</li>
                    <li><strong>Content Marketing:</strong> Copywriting, content creation</li>
                    <li><strong>Market Research:</strong> Analisis pasar dan konsumen</li>
                    <li><strong>Sales Management:</strong> Teknik penjualan dan negosiasi</li>
                </ul>
                
                <h5>Prospek Karir:</h5>
                <ul>
                    <li>Digital Marketing Specialist</li>
                    <li>Social Media Manager</li>
                    <li>E-Commerce Manager</li>
                    <li>Brand Manager</li>
                    <li>Sales Executive</li>
                    <li>Content Strategist</li>
                </ul>
                
                <h5>Fasilitas:</h5>
                <p>✅ Marketing Lab | ✅ E-Commerce Platform | ✅ Mini Store | ✅ Business Center</p>
            `
        },
        {
            title: '💰 AKT - Akuntansi',
            image: "{{ asset('images/akuntansi.jpg') }}",
            content: `
                <h5>Deskripsi Program</h5>
                <p>Jurusan Akuntansi mempelajari pencatatan keuangan, perpajakan, audit, dan sistem informasi akuntansi. Lulusan Akuntansi memiliki kompetensi untuk bekerja di berbagai bidang keuangan.</p>
                
                <h5>Materi Pembelajaran:</h5>
                <ul>
                    <li><strong>Akuntansi Dasar:</strong> Jurnal, buku besar, laporan keuangan</li>
                    <li><strong>Akuntansi Perusahaan:</strong> Akuntansi manufaktur dan dagang</li>
                    <li><strong>Perpajakan:</strong> PPh, PPN, dan pelaporan pajak</li>
                    <li><strong>Software Akuntansi:</strong> MYOB, Accurate, SAP</li>
                    <li><strong>Audit:</strong> Pemeriksaan dan verifikasi keuangan</li>
                    <li><strong>Akuntansi Digital:</strong> E-accounting, fintech</li>
                </ul>
                
                <h5>Prospek Karir:</h5>
                <ul>
                    <li>Akuntan</li>
                    <li>Tax Consultant</li>
                    <li>Auditor</li>
                    <li>Finance Staff</li>
                    <li>Cost Accountant</li>
                    <li>Financial Analyst</li>
                </ul>
                
                <h5>Fasilitas:</h5>
                <p>✅ Accounting Lab | ✅ Software Akuntansi Original | ✅ Tax Simulation | ✅ Banking Simulation</p>
            `
        }
    ];

    // Data tentang sekolah
    const schoolData = {
        title: '🏫 SMK Bakti Nusantara 666',
        image: "{{ asset('images/sekolah.jpeg') }}",
        content: `
            <h5>Sejarah Sekolah</h5>
            <p>SMK Bakti Nusantara didirikan pada tahun 2007 dengan visi menjadi sekolah kejuruan terdepan dalam mencetak lulusan yang kompeten, professional, dan berakhlak mulia. Selama lebih dari 25 tahun, sekolah kami telah menghasilkan ribuan alumni yang sukses di berbagai bidang.</p>
            
            <h5>Visi Sekolah</h5>
            <p>Menjadi lembaga pendidikan kejuruan yang unggul, inovatif, dan berdaya saing global dengan menghasilkan lulusan yang profesional, berkarakter, dan berwawasan teknologi.</p>
            
            <h5>Misi Sekolah</h5>
            <ul>
                <li>Menyelenggarakan pendidikan berkualitas berbasis kompetensi dan teknologi</li>
                <li>Mengembangkan kurikulum yang relevan dengan kebutuhan industri</li>
                <li>Membangun karakter siswa yang berakhlak mulia dan berwawasan global</li>
                <li>Menjalin kerjasama dengan industri untuk link and match</li>
                <li>Menyediakan fasilitas pembelajaran yang modern dan memadai</li>
            </ul>
            
            <h5>Prestasi Sekolah</h5>
            <ul>
                <li>🏆 Juara 1 LKS Tingkat Nasional - Web Technology (2023)</li>
                <li>🏆 Juara 2 LKS Tingkat Nasional - Graphic Design Technology (2023)</li>
                <li>🏆 Juara 1 Lomba Animasi Tingkat Provinsi (2024)</li>
                <li>🏆 Sekolah Adiwiyata Tingkat Nasional (2022)</li>
                <li>🏆 Akreditasi A dari BAN-SM</li>
            </ul>
            
            <h5>Fasilitas Sekolah</h5>
            <div class="row mt-3">
                <div class="col-md-6">
                    <ul>
                        <li>✅ 50+ Ruang Kelas Ber-AC</li>
                        <li>✅ 15 Laboratorium Komputer</li>
                        <li>✅ Studio Multimedia</li>
                        <li>✅ Perpustakaan Digital</li>
                        <li>✅ Auditorium 500 Kapasitas</li>
                        <li>✅ Free WiFi Area</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul>
                        <li>✅ Lapangan Olahraga</li>
                        <li>✅ Masjid</li>
                        <li>✅ Kantin & Food Court</li>
                        <li>✅ Area Parkir Luas</li>
                        <li>✅ Bursa Kerja Khusus (BKK)</li>
                        <li>✅ Unit Kesehatan Sekolah</li>
                    </ul>
                </div>
            </div>
            
            <h5>Kerjasama Industri</h5>
            <p>SMK Negeri 1 Bandung menjalin kerjasama dengan lebih dari 100+ perusahaan untuk program magang, prakerin, dan rekrutmen lulusan, antara lain:</p>
            <ul>
                <li>🤝 Google Indonesia</li>
                <li>🤝 Tokopedia</li>
                <li>🤝 Gojek</li>
                <li>🤝 Bank BCA</li>
                <li>🤝 Telkom Indonesia</li>
                <li>🤝 Dan masih banyak lagi...</li>
            </ul>
            
            <h5>Tingkat Kelulusan & Penyerapan</h5>
            <div class="alert alert-success mt-3">
                <strong>📊 Statistik:</strong>
                <ul class="mb-0 mt-2">
                    <li>Tingkat Kelulusan: 99.8%</li>
                    <li>Diterima di Perguruan Tinggi: 65%</li>
                    <li>Terserap di Dunia Kerja: 85%</li>
                    <li>Wirausaha: 10%</li>
                </ul>
            </div>
            
            <h5>Kontak Informasi</h5>
            <p>
                📍 Alamat: Jl. Pendidikan No. 123, Bandung, Jawa Barat<br>
                📞 Telepon: (022) 1234567<br>
                📧 Email: info@smkn1bandung.sch.id<br>
                🌐 Website: www.smkn1bandung.sch.id<br>
                📱 Instagram: @smkn1bandung
            </p>
        `
    };

    function openModal(index) {
        const modal = document.getElementById('customModal');
        const data = modalData[index];
        
        document.getElementById('modalTitle').textContent = data.title;
        document.getElementById('modalImage').src = data.image;
        document.getElementById('modalText').innerHTML = data.content;
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function openJurusanModal(index) {
        const modal = document.getElementById('customModal');
        const data = jurusanData[index];
        
        document.getElementById('modalTitle').textContent = data.title;
        document.getElementById('modalImage').src = data.image;
        document.getElementById('modalText').innerHTML = data.content;
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function openSchoolModal() {
        const modal = document.getElementById('customModal');
        
        document.getElementById('modalTitle').textContent = schoolData.title;
        document.getElementById('modalImage').src = schoolData.image;
        document.getElementById('modalText').innerHTML = schoolData.content;
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('customModal');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // Auto-play carousel
    var myCarousel = document.querySelector('#ppdbCarousel')
    var carousel = new bootstrap.Carousel(myCarousel, {
        interval: 5000,
        wrap: true
    })
</script>
@endpush
@endsection