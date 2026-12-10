@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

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
        'paid'                 => ['Lunas', 'badge-success'],
        'waiting_verification' => ['Menunggu Verifikasi', 'badge-warning'],
        'rejected'             => ['Ditolak', 'badge-danger'],
    ];
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Daftar Pesanan</h1>
</div>

@include('admin.partials.alerts')
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

{{-- Cari & filter --}}
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="form-row">
            <div class="col-md-5 mb-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari invoice / nama / No. HP">
            </div>
            <div class="col-md-4 mb-2">
                <select name="status" class="custom-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-search fa-sm mr-1"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Semua Pesanan</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pemesan</th>
                        <th>No. HP</th>
                        <th class="text-right">Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                    <tr>
                        <td class="font-weight-bold text-nowrap">{{ $order->invoice_number }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="text-nowrap">{{ $order->customer_phone }}</td>
                        <td class="text-right text-nowrap">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td class="text-nowrap">
                            <span class="badge {{ $badge[$order->status] ?? 'badge-secondary' }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            @php
                                [$payLabel, $payClass] = $payBadge[$order->payment->status ?? ''] ?? ['Belum Bayar', 'badge-light border text-muted'];
                            @endphp
                            <span class="badge {{ $payClass }}">{{ $payLabel }}</span>
                        </td>
                        <td class="text-nowrap">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Detail</a>
                            <a href="{{ route('admin.orders.nota', $order) }}" target="_blank"
                               class="btn btn-sm btn-secondary">Nota</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{ $orders->links('pagination::bootstrap-4') }}
@endsection