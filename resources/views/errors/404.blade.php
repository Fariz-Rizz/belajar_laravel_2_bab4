@extends('layouts.master')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="text-center py-5">
    <i class="bi bi-exclamation-circle fs-1 text-danger"></i>
    <h2 class="fw-bold mt-3">404 - Halaman Tidak Ditemukan</h2>
    <p class="text-muted">Halaman yang kamu cari tidak ada.</p>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
        <i class="bi bi-house me-1"></i>Kembali ke Dashboard
    </a>
</div>
@endsection
