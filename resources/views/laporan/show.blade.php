@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')

@php
    $user = auth()->user();
    $backRoute = match($user->role) {
        'petugas'    => route('web.petugas.laporan.index'),
        'admin',
        'super_admin'=> route('web.admin.laporan.index'),
        default      => route('web.laporan.index'),
    };
@endphp

<div class="mb-4 d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0"><i class="bi bi-file-text me-2 text-primary"></i>Detail Laporan</h4>
    <a href="{{ $backRoute }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-4">
    {{-- Info Laporan --}}
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold">{{ $laporan->judul }}</span>
                <span class="badge badge-{{ $laporan->status }} px-3 py-2">{{ $laporan->status_label }}</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <div class="text-muted small mb-1">Pelapor</div>
                        <div class="fw-semibold">{{ $laporan->user->name }}</div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small mb-1">Kategori</div>
                        <span class="badge bg-secondary px-3 py-2">{{ $laporan->kategori }}</span>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted small mb-1">Tanggal Lapor</div>
                        <div>{{ $laporan->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small mb-1">Deskripsi</div>
                    <div class="bg-light rounded p-3">{{ $laporan->deskripsi }}</div>
                </div>

                @if($laporan->catatan_admin)
                <div class="mb-3">
                    <div class="text-muted small mb-1">Catatan Admin</div>
                    <div class="bg-light rounded p-3 border-start border-3 border-warning">{{ $laporan->catatan_admin }}</div>
                </div>
                @endif

                @if($laporan->catatan_petugas)
                <div class="mb-3">
                    <div class="text-muted small mb-1">Catatan Petugas</div>
                    <div class="bg-light rounded p-3 border-start border-3 border-info">{{ $laporan->catatan_petugas }}</div>
                </div>
                @endif

                @if($laporan->petugas)
                <div>
                    <div class="text-muted small mb-1">Petugas Ditugaskan</div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-badge text-success"></i>
                        <span>{{ $laporan->petugas->name }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ── AKSI ADMIN ─────────────────────────────────── --}}
        @if($user->isAdminOrAbove() && in_array($laporan->status, ['pending', 'diverifikasi']))
        <div class="card mb-3">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-shield-check me-2 text-primary"></i>Tindakan Admin
            </div>
            <div class="card-body p-4">
                @php $petugasList = \App\Models\User::where('role','petugas')->get(); @endphp

                <div class="row g-3">
                    {{-- Verifikasi --}}
                    @if($laporan->status === 'pending')
                    <div class="col-md-6">
                        <form action="{{ route('web.admin.laporan.verifikasi', $laporan) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="mb-2">
                                <textarea name="catatan_admin" class="form-control form-control-sm" rows="2"
                                          placeholder="Catatan verifikasi (opsional)"></textarea>
                            </div>
                            <button class="btn btn-success btn-sm w-100">
                                <i class="bi bi-check-circle me-1"></i>Verifikasi Laporan
                            </button>
                        </form>
                    </div>
                    {{-- Tolak --}}
                    <div class="col-md-6">
                        <form action="{{ route('web.admin.laporan.tolak', $laporan) }}" method="POST">
                            @csrf @method('PATCH')
                            <div class="mb-2">
                                <textarea name="catatan_admin" class="form-control form-control-sm" rows="2"
                                          placeholder="Alasan penolakan (wajib)" required></textarea>
                            </div>
                            <button class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-x-circle me-1"></i>Tolak Laporan
                            </button>
                        </form>
                    </div>
                    @endif

                    {{-- Assign Petugas --}}
                    @if(in_array($laporan->status, ['pending','diverifikasi']))
                    <div class="col-12">
                        <form action="{{ route('web.admin.laporan.assign', $laporan) }}" method="POST"
                              class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <select name="petugas_id" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Petugas --</option>
                                @foreach($petugasList as $p)
                                <option value="{{ $p->id }}" {{ $laporan->petugas_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary btn-sm px-3 text-nowrap">
                                <i class="bi bi-person-check me-1"></i>Assign
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- ── AKSI PETUGAS ────────────────────────────────── --}}
        @if($user->isPetugas() && $laporan->petugas_id === $user->id && in_array($laporan->status, ['diverifikasi','diproses']))
        <div class="card mb-3">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-tools me-2 text-primary"></i>Update Progress
            </div>
            <div class="card-body p-4">
                <form action="{{ route('web.petugas.laporan.update-status', $laporan) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" class="form-select">
                            <option value="diproses" {{ $laporan->status == 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="selesai"  {{ $laporan->status == 'selesai'  ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Catatan Progress</label>
                        <textarea name="catatan_petugas" rows="3" class="form-control"
                                  placeholder="Isi progress penanganan...">{{ $laporan->catatan_petugas }}</textarea>
                    </div>
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan Update
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- ── AKSI WARGA ──────────────────────────────────── --}}
        @if($user->isWarga() && $laporan->status === 'pending')
        <div class="d-flex gap-2">
            <a href="{{ route('web.laporan.edit', $laporan) }}" class="btn btn-warning btn-sm px-3">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <form action="{{ route('web.laporan.destroy', $laporan) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm px-3">
                    <i class="bi bi-trash me-1"></i>Hapus
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Foto + Timeline --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-image me-2 text-primary"></i>Foto
            </div>
            <div class="card-body p-3">
                @if($laporan->foto)
                    <img src="{{ asset('storage/'.$laporan->foto) }}"
                         class="img-fluid rounded" style="width:100%;max-height:280px;object-fit:cover;">
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-image fs-1 opacity-25 d-block mb-1"></i>
                        <small>Tidak ada foto</small>
                    </div>
                @endif
            </div>
        </div>

        {{-- Timeline status --}}
        <div class="card">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-arrow-right-circle me-2 text-primary"></i>Alur Status
            </div>
            <div class="card-body p-3">
                @php
                    $timeline = [
                        'pending'      => ['Menunggu Verifikasi', 'clock',         'warning'],
                        'diverifikasi' => ['Diverifikasi Admin',  'check-circle',  'info'],
                        'diproses'     => ['Sedang Diproses',     'arrow-repeat',  'primary'],
                        'selesai'      => ['Selesai',             'check-circle-fill','success'],
                        'ditolak'      => ['Ditolak',             'x-circle',      'danger'],
                    ];
                    $statuses = $laporan->status === 'ditolak'
                        ? ['pending','ditolak']
                        : ['pending','diverifikasi','diproses','selesai'];
                @endphp
                <div class="d-flex flex-column gap-2">
                    @foreach($statuses as $s)
                    @php [$label, $icon, $color] = $timeline[$s]; @endphp
                    <div class="d-flex align-items-center gap-2 {{ $laporan->status === $s ? '' : 'opacity-35' }}">
                        <i class="bi bi-{{ $icon }} text-{{ $color }}"></i>
                        <span class="{{ $laporan->status === $s ? 'fw-semibold' : '' }}">{{ $label }}</span>
                        @if($laporan->status === $s)
                        <span class="badge badge-{{ $s }} ms-auto">Saat ini</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
