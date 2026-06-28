@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-primary"></i>Edit User</h4>
</div>

<div class="card" style="max-width:560px">
    <div class="card-body p-4">
        <form action="{{ route('web.superadmin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Role</label>
                <select name="role" class="form-select">
                    @foreach(['warga','petugas','admin','super_admin'] as $r)
                    <option value="{{ $r }}" {{ $user->role == $r ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$r)) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Password Baru <span class="text-muted">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
                <a href="{{ route('web.superadmin.users.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
