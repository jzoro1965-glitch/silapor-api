@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">Selamat datang, {{ auth()->user()->name }}</small>
    </div>
    <a href="{{ route('web.laporan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Buat Laporan
    </a>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3" style="border-color:#1565C0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Laporan</div>
                    <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
                </div>
                <i class="bi bi-file-text fs-1 text-primary opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3" style="border-color:#FFC107">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="fs-2 fw-bold text-warning">{{ $pending }}</div>
                </div>
                <i class="bi bi-clock fs-1 text-warning opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3" style="border-color:#0D6EFD">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Diproses</div>
                    <div class="fs-2 fw-bold text-info">{{ $proses }}</div>
                </div>
                <i class="bi bi-arrow-repeat fs-1 text-info opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3" style="border-color:#198754">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Selesai</div>
                    <div class="fs-2 fw-bold text-success">{{ $selesai }}</div>
                </div>
                <i class="bi bi-check-circle fs-1 text-success opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Terbaru -->
<div class="card">
    <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-clock-history me-2 text-primary"></i>Laporan Terbaru
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($terbaru as $item)
                    <tr>
                        <td>{{ $item->judul }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td>
                            <span class="badge badge-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('web.laporan.edit', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada laporan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection