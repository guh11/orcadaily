@extends('layouts.admin')

@section('title', 'Kode Voucher')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kode Voucher</h1>
    <a href="{{ route('admin.vouchers.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Buat Voucher
    </a>
</div>

@include('admin.partials.alerts')

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Voucher</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Kode</th>
                        <th>Potongan</th>
                        <th>Min. Belanja</th>
                        <th>Terpakai</th>
                        <th>Berlaku Hingga</th>
                        <th>Status</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                        @php
                            $badge = ['Aktif' => 'success', 'Nonaktif' => 'warning', 'Kedaluwarsa' => 'secondary', 'Habis' => 'danger'][$voucher->status];
                        @endphp
                        <tr>
                            <td>
                                <code class="font-weight-bold text-success">{{ $voucher->code }}</code>
                                <small class="d-block text-muted">{{ $voucher->description }}</small>
                            </td>
                            <td class="text-nowrap">
                                {{ $voucher->label }}
                                @if ($voucher->max_discount)
                                    <small class="d-block text-muted">maks. Rp {{ number_format($voucher->max_discount, 0, ',', '.') }}</small>
                                @endif
                            </td>
                            <td class="text-nowrap">Rp {{ number_format($voucher->min_purchase, 0, ',', '.') }}</td>
                            <td class="text-nowrap">{{ $voucher->used_count }} / {{ $voucher->quota }}</td>
                            <td class="text-nowrap">{{ $voucher->valid_until->format('d M Y H:i') }}</td>
                            <td><span class="badge badge-{{ $badge }} px-2 py-1">{{ $voucher->status }}</span></td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada voucher. Klik "Buat Voucher" untuk menambahkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $vouchers->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
