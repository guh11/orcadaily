@extends('layouts.app')

@section('title', 'Pesanan Saya & Lacak Pesanan')
@section('description', 'Lihat daftar riwayat pesanan dan lacak status pengiriman pesanan Orca Daily Batam.')

@section('content')
@php
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
    $badgeMap = [
        'pending'    => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        'processing' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
        'shipping'   => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
        'completed'  => 'bg-success-subtle text-success-emphasis border border-success-subtle',
        'cancelled'  => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
    ];
    $steps = [
        'pending'    => 'Pesanan dibuat',
        'processing' => 'Diproses dapur Orca Daily',
        'shipping'   => 'Sedang dikirim kurir',
        'completed'  => 'Pesanan selesai diterima',
    ];
@endphp

<main class="flex-1 -mt-16 orca-bs-scope">
    <section class="bg-primary-dark text-on-primary-dark pt-28 pb-4 border-b border-white/10">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 pb-2">
                <div>
                    <span class="font-label text-label-md text-lime-fresh text-uppercase">Akun &amp; Pengiriman</span>
                    <h1 class="font-display text-headline-lg text-white mt-1 mb-1">Pesanan Saya</h1>
                    <p class="font-body text-body-md text-frost-mint mb-0">
                        Pantau daftar riwayat pesanan akunmu atau lacak pesanan menggunakan nomor invoice &amp; WhatsApp.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('orders.track') }}" class="btn btn-light rounded-pill px-4 fw-semibold text-success">
                        <i class="bi bi-bag-check me-1"></i> Pesanan Saya
                    </a>
                    <a href="{{ route('user.profile') }}" class="btn btn-outline-light rounded-pill px-4 fw-semibold">
                        <i class="bi bi-person-gear me-1"></i> Profil Saya
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="row g-4 align-items-start">
            @if (! $order)
            {{-- Form Lacak Pesanan --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="orca-icon-box"><i class="bi bi-search"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-0 text-dark">Lacak Pesanan</h2>
                                <small class="text-muted">Cek status via No. Invoice &amp; No. HP</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('orders.track') }}" method="GET">
                            <div class="mb-3">
                                <label for="track-invoice" class="form-label fw-semibold small text-dark">No. Invoice</label>
                                <input id="track-invoice" type="text" name="invoice" value="{{ request('invoice') }}"
                                       class="form-control" placeholder="Contoh: INV-20261209-0001" required>
                            </div>
                            <div class="mb-3">
                                <label for="track-phone" class="form-label fw-semibold small text-dark">No. HP / WhatsApp</label>
                                <input id="track-phone" type="tel" name="phone" value="{{ request('phone') }}" autocomplete="tel"
                                       class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                                <i class="bi bi-compass me-1"></i> Lacak Sekarang
                            </button>
                            @if ($searched)
                                <a href="{{ route('orders.track') }}" class="btn btn-link btn-sm w-100 text-decoration-none mt-2 text-muted">
                                    Reset Pencarian
                                </a>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            @endif
            {{-- Detail Pelacakan & Riwayat Pesanan --}}
            <div class="{{ $order ? 'col-lg-8 mx-auto' : 'col-lg-8' }} d-flex flex-column gap-4">
                @if ($searched && ! $order)
                    <div class="alert alert-danger rounded-4 mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-circle-fill fs-5"></i>
                        <div>Pesanan tidak ditemukan. Pastikan kombinasi <strong>No. Invoice</strong> dan <strong>No. HP</strong> sudah sesuai.</div>
                    </div>
                @endif

                @if ($order)
                    @php
                        $keys = array_keys($steps);
                        $current = array_search($order->status, $keys);
                    @endphp
                    <a href="{{ route('orders.track') }}" class="btn btn-link text-decoration-none px-0 align-self-start">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan Saya
                    </a>                
                    <div class="card shadow-sm border-0" id="detail-lacak">
                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="text-muted small d-block">Detail Pelacakan Invoice</span>
                                <span class="fw-bold fs-6 text-dark font-mono">{{ $order->invoice_number }}</span>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 {{ $badgeMap[$order->status] ?? 'bg-secondary-subtle text-secondary-emphasis' }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3 mb-4 small">
                                <div class="col-sm-4">
                                    <span class="text-muted d-block">Penerima</span>
                                    <strong class="text-dark">{{ $order->customer_name }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted d-block">Tanggal Pesan</span>
                                    <strong class="text-dark">{{ $order->created_at->format('d M Y, H:i') }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted d-block">Alamat Pengiriman</span>
                                    <strong class="text-dark text-break">{{ $order->shipping_address }}</strong>
                                </div>
                            </div>

                            <div class="table-responsive border rounded-3 mb-4">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3 py-2">Produk</th>
                                            <th class="text-center py-2">Qty</th>
                                            <th class="text-end pe-3 py-2">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr>
                                                <td class="ps-3 py-2 fw-medium text-break">{{ $item->product->name ?? 'Produk tidak tersedia' }}</td>
                                                <td class="text-center py-2">{{ $item->quantity }}</td>
                                                <td class="text-end pe-3 py-2">{{ $rupiah($item->subtotal) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        @if (($order->discount_amount ?? 0) > 0)
                                            <tr>
                                                <td colspan="2" class="ps-3 py-2 text-muted small">Potongan Voucher</td>
                                                <td class="text-end pe-3 py-2 text-success small">-{{ $rupiah($order->discount_amount) }}</td>
                                            </tr>
                                        @endif
                                        <tr class="fw-bold">
                                            <td colspan="2" class="ps-3 py-2">Total Pembayaran</td>
                                            <td class="text-end pe-3 py-2 text-success">{{ $rupiah($order->grand_total) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <h3 class="h6 fw-bold text-dark mb-3">Progres Pengiriman</h3>
                            @if ($order->status === 'cancelled')
                                <div class="alert alert-danger rounded-3 mb-0 py-2 small">
                                    <i class="bi bi-x-octagon-fill me-1"></i> Pesanan ini telah dibatalkan.
                                </div>
                            @else
                                <div class="row g-2">
                                    @foreach ($steps as $key => $label)
                                        @php $done = $current !== false && array_search($key, $keys) <= $current; @endphp
                                        <div class="col-sm-6 col-md-3">
                                            <div class="p-2 rounded-3 border h-100 d-flex align-items-center gap-2 {{ $done ? 'bg-success-subtle border-success-subtle text-success-emphasis' : 'bg-light text-muted' }}">
                                                <i class="bi {{ $done ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>
                                                <span class="small fw-semibold">{{ $label }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($order->status === 'pending')
                                <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-end gap-2">
                                    <a href="{{ route('payment.confirm', ['invoice' => $order->invoice_number]) }}" class="btn btn-primary btn-sm rounded-pill px-3">
                                        <i class="bi bi-receipt me-1"></i> Konfirmasi Pembayaran
                                    </a>
                                    <form action="{{ route('orders.cancel', $order) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin membatalkan pesanan {{ $order->invoice_number }}?')">
                                        @csrf
                                        <input type="hidden" name="phone" value="{{ $order->customer_phone }}">
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                @if (! $order)
                {{-- Riwayat Pesanan Saya --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="orca-icon-box"><i class="bi bi-clock-history"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-0 text-dark">Riwayat Pesanan Saya</h2>
                                <small class="text-muted">Daftar transaksi yang terhubung dengan akunmu</small>
                            </div>
                        </div>
                        @auth
                            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                                {{ ($myOrders ?? collect())->count() }} Pesanan
                            </span>
                        @endauth
                    </div>

                    <div class="card-body p-4">
                        @auth
                            @if (($myOrders ?? collect())->isEmpty())
                                <div class="text-center py-4">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                         style="width: 56px; height: 56px; background: #E8F5EE; color: #0F5132;">
                                        <i class="bi bi-bag-x fs-4"></i>
                                    </div>
                                    <h3 class="h6 fw-bold text-dark mb-1">Belum Ada Riwayat Pesanan</h3>
                                    <p class="text-muted small mb-3">Yuk pilih menu frozen food &amp; sambal praktis favoritmu di katalog Orca Daily.</p>
                                    <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                        <i class="bi bi-grid me-1"></i> Jelajahi Katalog
                                    </a>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead class="table-light small text-uppercase text-muted">
                                            <tr>
                                                <th class="ps-3">No. Invoice</th>
                                                <th>Tanggal</th>
                                                <th>Item</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th class="text-end pe-3">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($myOrders as $hist)
                                                @php
                                                    $isSelected = $order && $order->id === $hist->id;
                                                @endphp
                                                <tr class="{{ $isSelected ? 'table-success' : '' }}">
                                                    <td class="ps-3 fw-bold font-mono small text-dark text-nowrap">{{ $hist->invoice_number }}</td>
                                                    <td class="small text-muted text-nowrap">{{ $hist->created_at->format('d M Y, H:i') }}</td>
                                                    <td class="small">{{ $hist->items->sum('quantity') }} pcs</td>
                                                    <td class="fw-semibold text-success small text-nowrap">{{ $rupiah($hist->grand_total) }}</td>
                                                    <td>
                                                        <span class="badge rounded-pill {{ $badgeMap[$hist->status] ?? 'bg-secondary-subtle text-secondary-emphasis' }}">
                                                            {{ $hist->status_label }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end pe-3 text-nowrap">
                                                        <a href="{{ route('orders.track', ['invoice' => $hist->invoice_number, 'phone' => $hist->customer_phone]) }}#detail-lacak"
                                                           class="btn btn-sm {{ $isSelected ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3">
                                                            Lacak Detail
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-4 px-2">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                     style="width: 56px; height: 56px; background: #E8F5EE; color: #0F5132;">
                                    <i class="bi bi-person-lock fs-4"></i>
                                </div>
                                <h3 class="h6 fw-bold text-dark mb-1">Masuk untuk Melihat Riwayat Pesanan</h3>
                                <p class="text-muted small mb-3 mx-auto" style="max-width: 440px;">
                                    Kamu tetap bisa melacak pesanan tanpa akun melalui formulir <strong>Lacak Pesanan</strong> di samping, atau masuk ke akunmu untuk menyimpan riwayat belanja otomatis.
                                </p>
                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Akun
                                    </a>
                                    <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                                        Daftar Akun
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
                 @endif
            </div>
        </div>
    </div>
</main>
@endsection
