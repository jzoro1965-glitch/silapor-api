@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Dashboard Admin</h4>
    <small class="text-muted">Monitor semua laporan masuk</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="card p-3 border-start border-4 border-secondary text-center">
            <div class="text-muted small">Total</div>
            <div class="fs-3 fw-bold">{{ $total }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 border-start border-4 border-warning text-center">
            <div class="text-muted small">Pending</div>
            <div class="fs-3 fw-bold text-warning">{{ $pending }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 border-start border-4 border-info text-center">
            <div class="text-muted small">Diverifikasi</div>
            <div class="fs-3 fw-bold text-info">{{ $diverifikasi }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 border-start border-4 border-danger text-center">
            <div class="text-muted small">Ditolak</div>
            <div class="fs-3 fw-bold text-danger">{{ $ditolak }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 border-start border-4 border-primary text-center">
            <div class="text-muted small">Diproses</div>
            <div class="fs-3 fw-bold text-primary">{{ $diproses }}</div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 border-start border-4 border-success text-center">
            <div class="text-muted small">Selesai</div>
            <div class="fs-3 fw-bold text-success">{{ $selesai }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2 text-primary"></i>Laporan Terbaru</span>
        <a href="{{ route('web.admin.laporan.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th>Petugas</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($terbaru as $item)
                    <tr>
                        <td class="fw-semibold">{{ Str::limit($item->judul, 35) }}</td>
                        <td class="text-muted small">{{ $item->user->name }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                        <td class="text-muted small">{{ $item->petugas?->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('web.admin.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
