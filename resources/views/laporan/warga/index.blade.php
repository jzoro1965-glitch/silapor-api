@extends('layouts.app')
@section('title', 'Laporan Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-file-text me-2 text-primary"></i>Laporan Saya</h4>
    <a href="{{ route('web.laporan.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-plus-circle me-1"></i>Buat Laporan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Tanggal</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $i => $item)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->judul }}</div>
                            <small class="text-muted">{{ Str::limit($item->deskripsi, 55) }}</small>
                        </td>
                        <td><span class="badge bg-secondary">{{ $item->kategori }}</span></td>
                        <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                        <td class="text-muted small">{{ $item->petugas?->name ?? '-' }}</td>
                        <td class="text-muted small">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('web.laporan.show', $item) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($item->status === 'pending')
                            <a href="{{ route('web.laporan.edit', $item) }}" class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('web.laporan.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                        Belum ada laporan.
                        <a href="{{ route('web.laporan.create') }}">Buat laporan pertama Anda</a>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
