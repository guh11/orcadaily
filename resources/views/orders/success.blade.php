@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="text-center py-5">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 64px"></i>
    <h3 class="mt-3">Pesanan Berhasil Dibuat!</h3>
    <p class="text-muted">Simpan nomor invoice ini untuk melacak pesananmu:</p>
    <div class="display-6 fw-bold my-3">{{ $invoice }}</div>
    <a href="{{ route('payment.confirm', ['invoice' => $invoice]) }}" class="btn btn-success rounded-pill px-4">Bayar Sekarang</a>
    <a href="/lacak-pesanan?invoice={{ $invoice }}" class="btn btn-outline-primary rounded-pill px-4">Lacak Pesanan</a>
    <a href="/checkout" class="btn btn-outline-secondary rounded-pill px-4">Pesan Lagi</a>
</div>

@if (session('clear_cart'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.OrcaCart && typeof window.OrcaCart.clear === 'function') {
            window.OrcaCart.clear();
        } else {
            try { localStorage.removeItem('orca_daily_cart_v1'); } catch (e) {}
        }
    });
</script>
@endif
@endsection