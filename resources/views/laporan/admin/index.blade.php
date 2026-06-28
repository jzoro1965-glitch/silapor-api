@extends('layouts.app')
@section('title', 'Semua Laporan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-primary"></i>Semua Laporan</h4>
    <span class="badge bg-primary px-3 py-2">{{ $laporan->count() }} laporan</span>
</div>

{{-- Filter status --}}
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <div class="d-flex gap-2 flex-wrap">
            <span class="text-muted small me-2 align-self-center">Filter:</span>
            @foreach(['','pending','diverifikasi','ditolak','diproses','selesai'] as $s)
            <a href="{{ $s ? '?status='.$s : request()->url() }}"
               class="btn btn-sm {{ request('status') === $s || (!request('status') && $s === '') ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $s ? ucfirst($s) : 'Semua' }}
            </a>
            @endforeach
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan->when(request('status'), fn($c) => $c->where('status', request('status'))) as $item)
                    <tr>
                        <td class="fw-semibold">{{ Str::limit($item->judul, 35) }}</td>
                        <td class="text-muted small">{{ $item->user->name }}</td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                        <td class="text-muted small">{{ $item->petugas?->name ?? '<span class="text-warning">Belum</span>' }}</td>
                        <td class="text-muted small">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('web.admin.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada laporan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
