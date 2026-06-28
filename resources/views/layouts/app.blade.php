<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiLapor - @yield('title', 'Sistem Laporan Warga')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4ff; }

        .navbar { background: linear-gradient(135deg, #1565C0, #1976D2); }

        .sidebar {
            min-height: calc(100vh - 56px);
            background: white;
            box-shadow: 2px 0 8px rgba(0,0,0,0.08);
            position: sticky; top: 56px;
        }
        .sidebar .nav-link {
            color: #555; border-radius: 8px;
            margin: 2px 8px; padding: 10px 16px;
            transition: all .15s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #EEF2FF; color: #1565C0; font-weight: 500;
        }
        .sidebar .nav-link i { width: 20px; }
        .sidebar-section {
            font-size: .7rem; font-weight: 700; letter-spacing: .08em;
            color: #9ca3af; text-transform: uppercase;
            padding: .75rem 1.5rem .25rem;
        }

        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }

        /* Role badges di navbar */
        .role-badge { font-size: .7rem; padding: .2rem .6rem; border-radius: 50px; }
        .role-warga       { background:#DBEAFE; color:#1D4ED8; }
        .role-petugas     { background:#D1FAE5; color:#065F46; }
        .role-admin       { background:#FEF3C7; color:#92400E; }
        .role-super_admin { background:#EDE9FE; color:#5B21B6; }

        /* Status badges */
        .badge-pending      { background:#FEF3C7; color:#92400E; }
        .badge-diverifikasi { background:#DBEAFE; color:#1D4ED8; }
        .badge-ditolak      { background:#FEE2E2; color:#991B1B; }
        .badge-diproses     { background:#CFFAFE; color:#155E75; }
        .badge-selesai      { background:#D1FAE5; color:#065F46; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ─── Navbar ─────────────────────────────────────────────────── --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('web.dashboard') }}">
            <i class="bi bi-bank me-2"></i>SiLapor
        </a>
        <span class="navbar-text text-white-50 d-none d-md-block small">Sistem Laporan Warga</span>

        @auth
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white small d-none d-md-flex align-items-center gap-2">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
                @php $role = auth()->user()->role; @endphp
                <span class="role-badge role-{{ $role }}">{{ ucfirst(str_replace('_',' ',$role)) }}</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
        @endauth
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        @auth
        {{-- ─── Sidebar ────────────────────────────────────────── --}}
        <div class="col-md-2 sidebar py-3 px-0">
            <nav class="nav flex-column">

                {{-- Dashboard (semua role) --}}
                <a class="nav-link {{ request()->routeIs('web.dashboard') ? 'active' : '' }}"
                   href="{{ route('web.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>

                {{-- ── WARGA ─────────────────────────────────── --}}
                @if(auth()->user()->isWarga())
                <div class="sidebar-section mt-2">Laporan Saya</div>
                <a class="nav-link {{ request()->routeIs('web.laporan.index') ? 'active' : '' }}"
                   href="{{ route('web.laporan.index') }}">
                    <i class="bi bi-file-text me-2"></i>Daftar Laporan
                </a>
                <a class="nav-link {{ request()->routeIs('web.laporan.create') ? 'active' : '' }}"
                   href="{{ route('web.laporan.create') }}">
                    <i class="bi bi-plus-circle me-2"></i>Buat Laporan
                </a>
                @endif

                {{-- ── PETUGAS ───────────────────────────────── --}}
                @if(auth()->user()->isPetugas())
                <div class="sidebar-section mt-2">Tugas Saya</div>
                <a class="nav-link {{ request()->routeIs('web.petugas.laporan.*') ? 'active' : '' }}"
                   href="{{ route('web.petugas.laporan.index') }}">
                    <i class="bi bi-clipboard-check me-2"></i>Laporan Ditugaskan
                </a>
                @endif

                {{-- ── ADMIN & SUPER ADMIN ───────────────────── --}}
                @if(auth()->user()->isAdminOrAbove())
                <div class="sidebar-section mt-2">Manajemen Laporan</div>
                <a class="nav-link {{ request()->routeIs('web.admin.laporan.*') ? 'active' : '' }}"
                   href="{{ route('web.admin.laporan.index') }}">
                    <i class="bi bi-list-ul me-2"></i>Semua Laporan
                </a>
                @endif

                {{-- ── SUPER ADMIN ──────────────────────────── --}}
                @if(auth()->user()->isSuperAdmin())
                <div class="sidebar-section mt-2">Super Admin</div>
                <a class="nav-link {{ request()->routeIs('web.superadmin.users.*') ? 'active' : '' }}"
                   href="{{ route('web.superadmin.users.index') }}">
                    <i class="bi bi-people me-2"></i>Kelola User
                </a>
                @endif

            </nav>
        </div>

        {{-- ─── Main Content ──────────────────────────────────── --}}
        <div class="col-md-10 py-4 px-4">
        @else
        <div class="col-12 py-4 px-4">
        @endauth

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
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
