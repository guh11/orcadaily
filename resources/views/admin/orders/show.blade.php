@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
@php
    $badge = [
        'pending'    => 'badge-secondary',
        'processing' => 'badge-warning',
        'shipping'   => 'badge-info',
        'completed'  => 'badge-success',
        'cancelled'  => 'badge-danger',
    ];
    $payBadge = [
        'paid'                 => ['Lunas / Terverifikasi', 'badge-success'],
        'waiting_verification' => ['Menunggu Verifikasi', 'badge-warning'],
        'rejected'             => ['Tidak Valid', 'badge-danger'],
    ];
    $isPaid = $order->payment && $order->payment->status === 'paid';
    [$payLabel, $payClass] = $payBadge[$order->payment->status ?? ''] ?? ['Belum Bayar', 'badge-secondary'];
@endphp

<div class="d-sm-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="small font-weight-bold">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke daftar
        </a>
        <h1 class="h3 mb-0 mt-1 text-gray-800">{{ $order->invoice_number }}</h1>
    </div>
    <span class="badge {{ $badge[$order->status] ?? 'badge-secondary' }} mt-2 mt-sm-0" style="font-size: 0.9rem;">
        {{ $order->status_label }}
    </span>
</div>

@include('admin.partials.alerts')
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<div class="row">
    {{-- Kiri: data pemesan & item --}}
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Pemesan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <div class="small text-gray-600">Nama</div>
                        {{ $order->customer_name }}
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="small text-gray-600">Email</div>
                        {{ $order->customer_email }}
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="small text-gray-600">No. HP</div>
                        {{ $order->customer_phone }}
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="small text-gray-600">Tanggal Pesan</div>
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="col-12 mb-3">
                        <div class="small text-gray-600">Alamat Pengiriman</div>
                        {{ $order->shipping_address }}
                    </div>
                    <div class="col-12">
                        <div class="small text-gray-600">Catatan</div>
                        {{ $order->notes ?: '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Item Pesanan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-right">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Produk tidak tersedia' }}</td>
                                <td class="text-right text-nowrap">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-right text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right">Subtotal</td>
                                <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right">Ongkir</td>
                                <td class="text-right">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="font-weight-bold">
                                <td colspan="3" class="text-right">Total</td>
                                <td class="text-right">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Kanan: aksi admin --}}
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Ubah Status</h6>
                <span class="badge {{ $payClass }}">{{ $payLabel }}</span>
            </div>
            <div class="card-body">
                @if ($order->status === 'cancelled')
                    <div class="text-muted small">
                        Pesanan ini sudah dibatalkan, jadi statusnya tidak bisa diubah lagi.
                    </div>
                @else
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        <select name="status" class="custom-select mb-3">
                            @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                                <option value="{{ $value }}"
                                    @selected($order->status === $value)
                                    @disabled($value === 'completed' && ! $isPaid)>
                                    {{ $label }}{{ $value === 'completed' && ! $isPaid ? ' (Butuh Verifikasi Bayar)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-check fa-sm mr-1"></i> Simpan Status
                        </button>
                    </form>
                    @if (! $isPaid)
                        <div class="alert alert-warning small mt-3 mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Verifikasi pembayaran terlebih dahulu sebelum menyelesaikan pesanan.
                            <a href="{{ route('admin.payments.index', ['search' => $order->invoice_number]) }}"
                               class="d-block font-weight-bold mt-1">
                                Buka Verifikasi Pembayaran &rarr;
                            </a>
                        </div>
                    @endif
                    <div class="small text-muted mt-2">
                        Memilih <strong>Dibatalkan</strong> akan mengembalikan stok produk.
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Lain</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.orders.nota', $order) }}" target="_blank"
                   class="btn btn-secondary btn-block mb-2">
                    <i class="fas fa-print fa-sm mr-1"></i> Cetak Nota
                </a>

                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus pesanan {{ $order->invoice_number }}? Data tidak bisa dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-block">
                        <i class="fas fa-trash fa-sm mr-1"></i> Hapus Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection