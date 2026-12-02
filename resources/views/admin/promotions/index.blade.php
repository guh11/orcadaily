@extends('layouts.admin')

@section('title', 'Promo & Flash Sale')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Promo &amp; Flash Sale</h1>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Promo
    </a>
</div>

@include('admin.partials.alerts')

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Promo</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Diskon</th>
                        <th>Harga Promo</th>
                        <th>Stok Flash</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($promotions as $promotion)
                        @php
                            $badge = ['Berjalan' => 'success', 'Terjadwal' => 'info', 'Berakhir' => 'secondary', 'Nonaktif' => 'warning'][$promotion->status];
                        @endphp
                        <tr>
                            <td>
                                <div class="font-weight-bold">{{ $promotion->product->name }}</div>
                                <small class="text-muted">{{ $promotion->title }}</small>
                            </td>
                            <td><span class="badge badge-light border">{{ $promotion->type_label }}</span></td>
                            <td>
                                {{ $promotion->discount_type === 'percentage'
                                    ? rtrim(rtrim(number_format($promotion->discount_value, 2, ',', '.'), '0'), ',') . '%'
                                    : 'Rp ' . number_format($promotion->discount_value, 0, ',', '.') }}
                            </td>
                            <td class="text-nowrap">
                                Rp {{ number_format($promotion->promo_price, 0, ',', '.') }}
                                <small class="d-block text-muted"><s>Rp {{ number_format($promotion->original_price, 0, ',', '.') }}</s></small>
                            </td>
                            <td class="text-nowrap">
                                @if ($promotion->flash_stock)
                                    {{ $promotion->sold_count }} / {{ $promotion->flash_stock }} terjual
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap small">
                                {{ $promotion->start_date->format('d M Y H:i') }}<br>
                                s/d {{ $promotion->end_date->format('d M Y H:i') }}
                            </td>
                            <td><span class="badge badge-{{ $badge }} px-2 py-1">{{ $promotion->status }}</span></td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.promotions.edit', $promotion) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.promotions.destroy', $promotion) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus promo ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada promo. Klik "Tambah Promo" untuk membuat yang pertama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $promotions->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
