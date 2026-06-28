@extends('layouts.app')
@section('title', 'Dashboard Super Admin')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Dashboard Super Admin</h4>
    <small class="text-muted">Kontrol penuh sistem SiLapor</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Laporan</div>
                    <div class="fs-2 fw-bold text-primary">{{ $totalLaporan }}</div>
                    <small class="text-warning">{{ $pending }} pending</small>
                </div>
                <i class="bi bi-file-text fs-1 text-primary opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-secondary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total User</div>
                    <div class="fs-2 fw-bold">{{ $totalUser }}</div>
                </div>
                <i class="bi bi-people fs-1 opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 border-start border-4 border-info">
            <div class="text-muted small">Warga</div>
            <div class="fs-2 fw-bold text-info">{{ $totalWarga }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">Petugas</div>
            <div class="fs-2 fw-bold text-success">{{ $totalPetugas }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="text-muted small">Admin</div>
            <div class="fs-2 fw-bold text-warning">{{ $totalAdmin }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ul me-2 text-primary"></i>Laporan Terbaru</span>
                <a href="{{ route('web.admin.laporan.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Judul</th><th>Status</th><th>Pelapor</th></tr>
                        </thead>
                        <tbody>
                            @forelse($terbaru as $item)
                            <tr>
                                <td class="fw-semibold">{{ Str::limit($item->judul, 35) }}</td>
                                <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                                <td class="text-muted small">{{ $item->user->name }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada laporan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-lightning-charge me-2 text-primary"></i>Aksi Cepat
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('web.superadmin.users.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-people me-2"></i>Kelola User
                </a>
                <a href="{{ route('web.superadmin.users.create') }}" class="btn btn-outline-success">
                    <i class="bi bi-person-plus me-2"></i>Tambah User
                </a>
                <a href="{{ route('web.admin.laporan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul me-2"></i>Semua Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
