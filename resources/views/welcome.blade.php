<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiLapor - Sistem Laporan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --blue-dark: #1565C0; --blue-mid: #1976D2; --blue-light: #42A5F5; }

        body { font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar { background: linear-gradient(135deg, var(--blue-dark), var(--blue-mid)); }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue-mid) 60%, var(--blue-light) 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -100px; right: -100px;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -80px; left: -80px;
        }
        .hero-title { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; line-height: 1.15; }
        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50px;
            padding: 0.3rem 1rem;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .hero-icon-card {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        .hero-icon-card i { font-size: 3.5rem; margin-bottom: 1rem; }

        /* Features */
        .feature-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: transform 0.25s, box-shadow 0.25s;
            height: 100%;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
        .feature-icon {
            width: 60px; height: 60px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Steps */
        .step-number {
            width: 48px; height: 48px;
            border-radius: 50%;
            background: var(--blue-mid);
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, var(--blue-dark), var(--blue-mid));
        }

        /* Stats */
        .stat-num { font-size: 2.5rem; font-weight: 800; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="/">
                <i class="bi bi-bank me-2"></i>SiLapor
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto ms-3">
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cara-kerja">Cara Kerja</a></li>
                </ul>
                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ route('web.dashboard') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero-section text-white">
        <div class="container py-5 position-relative" style="z-index:1">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="hero-badge"><i class="bi bi-shield-check me-1"></i>Layanan Warga Terpercaya</span>
                    <h1 class="hero-title mb-3">
                        Lapor Masalah,<br>
                        <span style="color:#90CAF9">Kami Tindak Lanjuti</span>
                    </h1>
                    <p class="lead opacity-85 mb-4">
                        SiLapor adalah platform pengaduan warga yang mudah, cepat, dan transparan.
                        Laporkan permasalahan infrastruktur di sekitar Anda langsung ke pihak berwenang.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('web.laporan.create') }}" class="btn btn-light text-primary fw-bold px-4 py-2">
                                <i class="bi bi-plus-circle me-2"></i>Buat Laporan
                            </a>
                            <a href="{{ route('web.dashboard') }}" class="btn btn-outline-light px-4 py-2">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-light text-primary fw-bold px-4 py-2">
                                <i class="bi bi-person-plus me-2"></i>Mulai Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light px-4 py-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sudah Punya Akun
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="hero-icon-card">
                                <i class="bi bi-file-earmark-text"></i>
                                <div class="fw-semibold">Buat Laporan</div>
                                <small class="opacity-75">Mudah & cepat</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-icon-card">
                                <i class="bi bi-search"></i>
                                <div class="fw-semibold">Pantau Status</div>
                                <small class="opacity-75">Real-time</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-icon-card">
                                <i class="bi bi-camera"></i>
                                <div class="fw-semibold">Lampirkan Foto</div>
                                <small class="opacity-75">Bukti visual</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="hero-icon-card">
                                <i class="bi bi-check-circle"></i>
                                <div class="fw-semibold">Selesai</div>
                                <small class="opacity-75">Terverifikasi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Fitur Unggulan</span>
                <h2 class="fw-bold">Kenapa Pilih SiLapor?</h2>
                <p class="text-muted">Platform yang dirancang untuk kemudahan pelaporan warga</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h5 class="fw-bold">Cepat & Mudah</h5>
                        <p class="text-muted mb-0">Buat laporan hanya dalam beberapa menit. Tidak perlu antri atau datang langsung ke kantor.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="feature-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h5 class="fw-bold">Transparan</h5>
                        <p class="text-muted mb-0">Pantau status laporan Anda secara real-time dari pending, diproses, hingga selesai.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="feature-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-image"></i>
                        </div>
                        <h5 class="fw-bold">Bukti Foto</h5>
                        <p class="text-muted mb-0">Lampirkan foto sebagai bukti visual untuk memperkuat laporan dan mempercepat penanganan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="feature-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-tags"></i>
                        </div>
                        <h5 class="fw-bold">Kategori Lengkap</h5>
                        <p class="text-muted mb-0">Tersedia kategori Jalan, Sampah, Lampu, Air, dan Lainnya untuk memudahkan pengelompokan laporan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="feature-icon bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h5 class="fw-bold">Aman & Terpercaya</h5>
                        <p class="text-muted mb-0">Data laporan Anda tersimpan dengan aman dan hanya dapat diakses oleh akun Anda.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="feature-icon bg-purple bg-opacity-10" style="background:#F3E5F5;color:#7B1FA2">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h5 class="fw-bold">Responsif</h5>
                        <p class="text-muted mb-0">Dapat diakses dari perangkat apa pun — ponsel, tablet, maupun komputer.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja -->
    <section id="cara-kerja" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Alur Sederhana</span>
                <h2 class="fw-bold">Cara Kerja SiLapor</h2>
                <p class="text-muted">Proses laporan dari awal hingga selesai</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-3 text-center">
                    <div class="step-number mx-auto mb-3">1</div>
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-person-plus text-primary fs-2 mb-2"></i>
                        <h6 class="fw-bold">Daftar Akun</h6>
                        <p class="text-muted small mb-0">Buat akun gratis dengan email Anda</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-number mx-auto mb-3">2</div>
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-pencil-square text-success fs-2 mb-2"></i>
                        <h6 class="fw-bold">Buat Laporan</h6>
                        <p class="text-muted small mb-0">Isi judul, deskripsi, kategori, dan foto</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-number mx-auto mb-3">3</div>
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-arrow-repeat text-warning fs-2 mb-2"></i>
                        <h6 class="fw-bold">Pantau Proses</h6>
                        <p class="text-muted small mb-0">Lihat status laporan diperbarui</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="step-number mx-auto mb-3">4</div>
                    <div class="card border-0 shadow-sm p-3">
                        <i class="bi bi-check-circle text-danger fs-2 mb-2"></i>
                        <h6 class="fw-bold">Masalah Teratasi</h6>
                        <p class="text-muted small mb-0">Laporan ditandai selesai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section text-white py-5">
        <div class="container text-center py-3">
            <h2 class="fw-bold mb-3">Siap Membuat Laporan?</h2>
            <p class="lead opacity-85 mb-4">Bergabunglah dan bantu tingkatkan kualitas layanan di lingkungan Anda</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                @auth
                    <a href="{{ route('web.laporan.create') }}" class="btn btn-light text-primary fw-bold px-5 py-2">
                        <i class="bi bi-plus-circle me-2"></i>Buat Laporan Sekarang
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-light text-primary fw-bold px-5 py-2">
                        <i class="bi bi-person-plus me-2"></i>Daftar Gratis
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light px-5 py-2">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-1 fw-semibold"><i class="bi bi-bank me-2"></i>SiLapor</p>
            <p class="small text-white-50 mb-0">Sistem Laporan Warga &copy; {{ date('Y') }}</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
