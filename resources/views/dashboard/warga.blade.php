@extends('layouts.app')
@section('title', 'Dashboard Warga')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">Selamat datang, {{ auth()->user()->name }}</small>
    </div>
    <a href="{{ route('web.laporan.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-plus-circle me-1"></i>Buat Laporan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Total Laporan</div>
            <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="text-muted small">Pending</div>
            <div class="fs-2 fw-bold text-warning">{{ $pending }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <div class="text-muted small">Diproses</div>
            <div class="fs-2 fw-bold text-info">{{ $proses }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">Selesai</div>
            <div class="fs-2 fw-bold text-success">{{ $selesai }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-clock-history me-2 text-primary"></i>Laporan Terbaru
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($terbaru as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->judul }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                        <td class="text-muted small">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('web.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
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
