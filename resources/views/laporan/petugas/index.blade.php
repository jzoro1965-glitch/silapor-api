@extends('layouts.app')
@section('title', 'Laporan Ditugaskan')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-clipboard-check me-2 text-primary"></i>Laporan Ditugaskan</h4>
    <small class="text-muted">Laporan yang perlu Anda tangani</small>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($laporan as $item)
                    <tr>
                        <td class="fw-semibold">{{ Str::limit($item->judul, 40) }}</td>
                        <td class="text-muted small">{{ $item->user->name }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                        <td class="text-muted small">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('web.petugas.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>Belum ada tugas
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
