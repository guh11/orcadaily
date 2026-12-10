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

@if (session('error'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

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

{{-- Akses Cepat Operasional --}}
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Pesanan &amp; Pembayaran</h6>
                <a href="{{ route('admin.orders.index') }}" class="small font-weight-bold">Semua pesanan &rarr;</a>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-gray-700">Pesanan menunggu diproses</span>
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="badge badge-warning">
                        {{ \App\Models\Order::where('status', 'pending')->count() }} Pending
                    </a>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-gray-700">Bukti transfer menunggu verifikasi</span>
                    <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification']) }}" class="badge badge-info">
                        {{ \App\Models\Payment::where('status', 'waiting_verification')->count() }} Menunggu
                    </a>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2">
                    <span class="text-gray-700">Total pesanan selesai</span>
                    <span class="badge badge-success">{{ \App\Models\Order::where('status', 'completed')->count() }} Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pintasan Manajemen</h6>
            </div>
            <div class="card-body d-flex flex-wrap" style="gap: 10px;">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-box mr-1"></i> Kelola Produk
                </a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-shopping-cart mr-1"></i> Kelola Pesanan
                </a>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-credit-card mr-1"></i> Verifikasi Pembayaran
                </a>
                <a href="{{ route('admin.vouchers.create') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-ticket-alt mr-1"></i> Buat Voucher
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-users mr-1"></i> Manajemen User
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
