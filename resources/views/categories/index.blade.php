{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.master')

@section('title', 'Daftar Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-tags text-primary me-2"></i>Daftar Kategori
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.88rem;">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="px-4 py-3 border-0">#</th>
                        <th class="py-3 border-0">Nama Kategori</th>
                        <th class="py-3 border-0">Slug</th>
                        <th class="py-3 border-0">Deskripsi</th>
                        <th class="py-3 border-0 text-center">Produk</th>
                        <th class="py-3 border-0 text-center">Status</th>
                        <th class="py-3 border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 text-muted">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>
                        <td class="py-3 fw-semibold">{{ $category->name }}</td>
                        <td class="py-3 text-muted small">{{ $category->slug }}</td>
                        <td class="py-3 text-muted">
                            {{ $category->description ? Str::limit($category->description, 50) : '-' }}
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge bg-primary">{{ $category->products_count }}</span>
                        </td>
                        <td class="py-3 text-center">
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('categories.edit', $category) }}"
                                    class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Modal Trigger --}}
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $category->id }}"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            {{-- Modal Konfirmasi Hapus --}}
                            <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            @if($category->products_count > 0)
                                                <div class="alert alert-warning">
                                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                                    Kategori <strong>{{ $category->name }}</strong> memiliki
                                                    <strong>{{ $category->products_count }}</strong> produk aktif
                                                    dan tidak dapat dihapus!
                                                </div>
                                            @else
                                                <p>Apakah kamu yakin ingin menghapus kategori
                                                    <strong>{{ $category->name }}</strong>?</p>
                                                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            @if($category->products_count == 0)
                                                <form action="{{ route('categories.destroy', $category) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="bi bi-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            <div class="fw-semibold">Tidak ada kategori ditemukan</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($categories->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3 px-4">
        <div class="text-muted small">
            Menampilkan <strong>{{ $categories->firstItem() }}</strong> –
            <strong>{{ $categories->lastItem() }}</strong> dari
            <strong>{{ $categories->total() }}</strong> kategori
        </div>
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
