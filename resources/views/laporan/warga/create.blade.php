@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Buat Laporan Baru</h4>
    <small class="text-muted">Laporkan permasalahan di lingkungan Anda</small>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('web.laporan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Laporan <span class="text-danger">*</span></label>
                <input type="text" name="judul"
                       class="form-control @error('judul') is-invalid @enderror"
                       value="{{ old('judul') }}"
                       placeholder="Contoh: Jalan berlubang di depan SDN 01">
                @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(['Jalan','Sampah','Lampu','Air','Lainnya'] as $k)
                    <option value="{{ $k }}" {{ old('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="deskripsi" rows="5"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Jelaskan permasalahan secara detail: lokasi, kondisi, dampak, dll.">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Pendukung <span class="text-muted">(opsional)</span></label>
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                <div class="form-text">Maks. 2MB. Format: JPG, PNG, WEBP</div>
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-send me-1"></i>Kirim Laporan
                </button>
                <a href="{{ route('web.laporan.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
