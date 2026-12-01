@extends('layouts.admin')

@section('title', 'Tambah Promo')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Promo</h1>
    <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali
    </a>
</div>

@include('admin.partials.alerts')

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin.promotions.store') }}" method="POST">
            @csrf
            @include('admin.promotions._form')
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Promo</button>
        </form>
    </div>
</div>
@endsection
