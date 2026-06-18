{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <h4 class="fw-bold">
            <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard
        </h4>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-box-seam fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Produk</div>
                    <div class="fw-bold fs-4">{{ \App\Models\Product::count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 p-3">
                    <i class="bi bi-tags fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Kategori</div>
                    <div class="fw-bold fs-4">{{ \App\Models\Category::count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-star fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Produk Featured</div>
                    <div class="fw-bold fs-4">{{ \App\Models\Product::where('is_featured', true)->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
