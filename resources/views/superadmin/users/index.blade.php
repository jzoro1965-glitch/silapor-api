@extends('layouts.app')
@section('title', 'Kelola User')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Kelola User</h4>
    <a href="{{ route('web.superadmin.users.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-person-plus me-1"></i>Tambah User
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th width="5%">No</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th width="12%">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $u)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td class="text-muted small">{{ $u->email }}</td>
                        <td>
                            <span class="badge role-{{ $u->role }} px-3 py-2">
                                {{ ucfirst(str_replace('_',' ',$u->role)) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('web.superadmin.users.edit', $u) }}"
                               class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                            <form action="{{ route('web.superadmin.users.destroy', $u) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada user</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
