@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Dashboard Overview</h1>
        <p class="mb-0 text-muted small">Ringkasan operasional Orca Daily Batam &bull; {{ now()->locale('id')->translatedFormat('d M Y') }}</p>
    </div>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary btn-sm shadow-sm mt-2 mt-sm-0">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Promo
    </a>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pengguna</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\User::count() }} Akun</div>
                        <small class="text-muted">{{ \App\Models\User::where('role', 'customer')->count() }} customer</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Katalog Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Products::count() }} Menu</div>
                        <a href="{{ route('admin.products.index') }}" class="small text-primary">Kelola katalog &rarr;</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Promo &amp; Voucher</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Promotion::running()->count() }} Promo Aktif</div>
                        <small class="text-muted">{{ \App\Models\Voucher::available()->count() }} voucher tersedia</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bolt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Ulasan Pembeli</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\ProductReview::count() }} Ulasan</div>
                        <a href="{{ route('admin.reviews.index') }}" class="small text-primary">Moderasi ulasan &rarr;</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-star fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
