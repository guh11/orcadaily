@extends('layouts.admin')

@section('title', 'Moderasi Ulasan')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Moderasi Ulasan Produk</h1>
</div>

@include('admin.partials.alerts')

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="form-row align-items-center">
            <div class="col-md-5 mb-2 mb-md-0">
                <input type="search" name="q" value="{{ $keyword }}" class="form-control form-control-sm"
                    placeholder="Cari ulasan, pelanggan, atau produk">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <select name="rating" class="custom-select custom-select-sm">
                    <option value="">Semua rating</option>
                    @foreach (range(5, 1) as $star)
                        <option value="{{ $star }}" @selected((int) request('rating') === $star)>{{ $star }} bintang</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search fa-sm mr-1"></i> Filter</button>
                @if ($keyword || request()->filled('rating'))
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-light btn-sm border">Reset</a>
                @endif
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Produk</th>
                        <th>Pelanggan</th>
                        <th>Rating</th>
                        <th style="min-width: 220px;">Ulasan</th>
                        <th>Tanggal</th>
                        <th>Beranda</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td class="font-weight-bold">{{ $review->product->name }}</td>
                            <td>{{ $review->user->name }}</td>
                            <td class="text-nowrap text-warning" title="{{ $review->rating }} dari 5">
                                {{ str_repeat('★', $review->rating) }}<span class="text-gray-400">{{ str_repeat('★', 5 - $review->rating) }}</span>
                            </td>
                            <td>{{ $review->comment }}</td>
                            <td class="text-nowrap small">{{ $review->created_at->format('d M Y') }}</td>
                            <td>
                                @if ($review->is_featured)
                                    <span class="badge badge-success px-2 py-1">Disematkan</span>
                                @else
                                    <span class="badge badge-light border px-2 py-1">Tidak</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <form action="{{ route('admin.reviews.featured', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $review->is_featured ? 'btn-success' : 'btn-outline-success' }}"
                                        title="{{ $review->is_featured ? 'Lepas dari beranda' : 'Sematkan ke beranda' }}">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada ulasan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $reviews->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
