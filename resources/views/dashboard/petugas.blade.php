@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Dashboard Petugas</h4>
    <small class="text-muted">Selamat datang, {{ auth()->user()->name }}</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Total Ditugaskan</div>
            <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 border-info">
            <div class="text-muted small">Sedang Diproses</div>
            <div class="fs-2 fw-bold text-info">{{ $diproses }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">Selesai</div>
            <div class="fs-2 fw-bold text-success">{{ $selesai }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-clipboard-check me-2 text-primary"></i>Laporan Terbaru Ditugaskan
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($terbaru as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->judul }}</td>
                        <td class="text-muted small">{{ $item->user->name }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                        <td>
                            <a href="{{ route('web.petugas.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada tugas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
