@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="text-center py-5">
    <i class="bi bi-check-circle-fill text-success fs-1 mb-3"></i>
    <h4 class="fw-bold">Anda berhasil masuk!</h4>
    <p class="text-muted">Silakan gunakan menu di sidebar untuk mulai membuat laporan.</p>
    <a href="{{ route('web.dashboard') }}" class="btn btn-primary mt-2">
        <i class="bi bi-speedometer2 me-1"></i>Ke Dashboard
    </a>
</div>
@endsection
