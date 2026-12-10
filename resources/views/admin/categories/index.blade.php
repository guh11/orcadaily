@extends('layouts.admin')

@section('title', 'Kategori Produk')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kategori Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm shadow-sm mt-2 mt-sm-0">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Produk
    </a>
</div>

@include('admin.partials.alerts')

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Kategori Baru</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="cat-name">Nama Kategori <span class="text-danger">*</span></label>
                        <input id="cat-name" type="text" name="name" class="form-control" placeholder="Contoh: Lauk Ungkep" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Kategori</th>
                                <th class="text-center text-nowrap">Jumlah Produk</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>
                                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="d-flex align-items-center" style="gap: 8px;">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                            <button type="submit" class="btn btn-sm btn-outline-success text-nowrap">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="text-center text-nowrap">{{ $category->products_count }}</td>
                                    <td class="text-right text-nowrap">
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada kategori terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
