@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@push('styles')
<style>
    .pay-card { background: #fff; border: 1px solid #e8eceb; border-radius: 16px; }
    .pay-head {
        padding: 16px 20px; border-bottom: 1px solid #e8eceb;
        font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700;
    }
    .pay-body { padding: 20px; }
    .pay-note { font-size: 13px; color: #6b7b76; }
    .pay-proof { max-width: 100%; max-height: 260px; border-radius: 12px; border: 1px solid #e8eceb; }
</style>
@endpush

@section('content')
@php
    $statusLabel = [
        'unpaid'               => ['Belum dibayar', 'bg-secondary'],
        'waiting_verification' => ['Menunggu verifikasi', 'bg-warning text-dark'],
        'paid'                 => ['Lunas', 'bg-success'],
        'rejected'             => ['Ditolak', 'bg-danger'],
    ];
    $payment = $order?->payment;
    $currentStatus = $payment->status ?? 'unpaid';
@endphp

<div class="mb-4">
    <h3 class="mb-1">Konfirmasi Pembayaran</h3>
    <div class="pay-note">Unggah bukti transfer atau QRIS memakai nomor invoice pesananmu.</div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">

    {{-- KIRI: form unggah --}}
    <div class="col-lg-7">

        @if ($payment && $payment->status === 'rejected')
            <div class="alert alert-danger">
                Bukti pembayaran sebelumnya ditolak. Silakan unggah ulang bukti yang benar.
                @if ($payment->notes)
                    <div class="mt-1"><strong>Catatan admin:</strong> {{ $payment->notes }}</div>
                @endif
            </div>
        @endif

        <div class="pay-card">
            <div class="pay-head">{{ $payment ? 'Unggah ulang bukti pembayaran' : 'Unggah bukti pembayaran' }}</div>
            <div class="pay-body">
                @if ($payment && $payment->status === 'paid')
                    <div class="text-success fw-semibold">Pembayaran sudah diverifikasi lunas. Terima kasih!</div>
                @else
                <form action="{{ route('payment.confirm.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nomor Invoice</label>
                        <input type="text" name="invoice_number"
                               value="{{ old('invoice_number', $order->invoice_number ?? request('invoice')) }}"
                               class="form-control" placeholder="INV-20261201-0001" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">Pilih metode</option>
                            <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Transfer Bank</option>
                            <option value="qris" @selected(old('payment_method') === 'qris')>QRIS</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" class="form-control"
                               accept="image/jpeg,image/png,image/webp" required>
                        <div class="pay-note mt-1">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    {{-- KANAN: info pesanan --}}
    <div class="col-lg-5">
        <div class="pay-card">
            <div class="pay-head">Detail Pesanan</div>
            <div class="pay-body">
                @if ($order)
                    <div class="mb-2"><span class="pay-note">Invoice</span><br>
                        <strong>{{ $order->invoice_number }}</strong></div>

                    <div class="mb-3">
                        <span class="pay-note">Status pembayaran</span><br>
                        <span class="badge {{ $statusLabel[$currentStatus][1] ?? 'bg-secondary' }}">
                            {{ $statusLabel[$currentStatus][0] ?? $currentStatus }}
                        </span>
                    </div>

                    <div class="pay-note mb-1">Item pesanan</div>
                    @foreach ($order->items as $item)
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ $item->product->name ?? 'Produk' }}</span>
                            <span>× {{ $item->quantity }}</span>
                        </div>
                    @endforeach

                    @if ($payment && $payment->payment_proof)
                        <hr>
                        <div class="pay-note mb-2">Bukti yang terkirim</div>
                        <img src="{{ asset('storage/' . $payment->payment_proof) }}" alt="Bukti pembayaran" class="pay-proof">
                    @endif
                @else
                    <div class="pay-note">
                        Isi nomor invoice lalu buka halaman ini dari link di halaman sukses pesanan,
                        atau tambahkan <code>?invoice=NOMOR_INVOICE</code> di alamat.
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection