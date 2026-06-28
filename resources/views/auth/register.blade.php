<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SiLapor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1565C0 0%, #1976D2 50%, #42A5F5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .register-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 460px;
            width: 100%;
        }
        .register-header {
            background: linear-gradient(135deg, #1565C0, #1976D2);
            padding: 1.75rem 2rem;
            text-align: center;
            color: white;
        }
        .register-header .logo-icon { font-size: 2.5rem; margin-bottom: 0.4rem; }
        .register-body { padding: 2rem; }
        .form-control:focus { border-color: #1976D2; box-shadow: 0 0 0 0.2rem rgba(25,118,210,0.25); }
        .btn-register {
            background: linear-gradient(135deg, #1565C0, #1976D2);
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 600;
        }
        .btn-register:hover { background: linear-gradient(135deg, #0D47A1, #1565C0); }
        .input-group-text { background: #EEF2FF; border-color: #dee2e6; color: #1976D2; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <div class="logo-icon"><i class="bi bi-bank"></i></div>
            <h4 class="fw-bold mb-1">SiLapor</h4>
            <p class="mb-0 opacity-75 small">Buat akun baru</p>
        </div>
        <div class="register-body">
            <h5 class="fw-bold mb-1">Daftar Akun</h5>
            <p class="text-muted small mb-4">Isi data di bawah untuk membuat akun</p>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Nama lengkap Anda"
                               required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="email@contoh.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register btn-primary w-100 text-white">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <div class="text-center mt-3">
                <p class="text-muted small mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
