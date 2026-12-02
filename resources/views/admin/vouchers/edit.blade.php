@extends('layouts.admin')

@section('title', 'Edit Voucher')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Voucher {{ $voucher->code }}</h1>
    <a href="{{ route('admin.vouchers.index') }}" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

@include('admin.partials.alerts')

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin.vouchers.update', $voucher) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.vouchers._form')
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Perbarui Voucher</button>
        </form>
    </div>
</div>
@endsection
