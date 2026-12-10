@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')
@section('description', 'Unggah bukti transfer Bank atau QRIS untuk pesanan Orca Daily Batam.')

@section('content')
@php
    $rupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');
    $payment = $order?->payment;
    $statusMap = [
        'paid'                 => ['Valid / Lunas', 'orca-status--paid', 'bi-check-circle-fill'],
        'waiting_verification' => ['Menunggu Verifikasi', 'orca-status--wait', 'bi-hourglass-split'],
        'rejected'             => ['Tidak Valid', 'orca-status--reject', 'bi-x-circle-fill'],
    ];
    $status = $statusMap[$payment->status ?? ''] ?? ['Belum Dibayar', 'orca-status--none', 'bi-clock'];
    $canUpload = $order && $order->status !== 'cancelled' && ($payment->status ?? null) !== 'paid';
@endphp

<main class="flex-1 -mt-16 orca-bs-scope">
    <section class="bg-primary-dark text-on-primary-dark pt-28 pb-4 border-b border-white/10">
        <div class="container">
            <div class="pb-2">
                <span class="font-label text-label-md text-lime-fresh text-uppercase">Pembayaran</span>
                <h1 class="font-display text-headline-lg text-white mt-1 mb-1">Konfirmasi Pembayaran</h1>
                <p class="font-body text-body-md text-frost-mint mb-0">
                    Cari pesanan dengan nomor invoice, lalu unggah foto bukti transfer Bank atau QRIS.
                </p>
            </div>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="row g-4 align-items-start">
            {{-- Cari invoice --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="orca-icon-box"><i class="bi bi-search" aria-hidden="true"></i></span>
                            <div>
                                <h2 class="h6 fw-bold mb-0 text-dark">Cari Pesanan</h2>
                                <small class="text-muted">Masukkan nomor invoice pesananmu</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('payment.confirm') }}" method="GET">
                            <label for="invoice" class="form-label">No. Invoice</label>
                            <input id="invoice" type="text" name="invoice" value="{{ request('invoice') }}"
                                   class="form-control mb-3" placeholder="Contoh: INV-20261209-0001" required>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                                <i class="bi bi-search me-1" aria-hidden="true"></i> Cari Invoice
                            </button>
                        </form>

                        <div class="rounded-3 p-3 mt-4 small" style="background: #F4FBF8;">
                            <div class="fw-semibold text-dark mb-1">Metode yang Didukung</div>
                            <div class="text-muted">QRIS, Transfer BCA, dan Mandiri. Info rekening dapat ditanyakan via WhatsApp +62 812-7000-4521.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                @if (! request()->filled('invoice'))
                    {{-- Belum mencari --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5 text-center">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 56px; height: 56px; background: #E8F5EE; color: #0F5132;">
                                <i class="bi bi-receipt fs-4" aria-hidden="true"></i>
                            </div>
                            <h2 class="h6 fw-bold text-dark mb-1">Belum Ada Invoice Dipilih</h2>
                            <p class="text-muted small mb-0 mx-auto" style="max-width: 420px;">
                                Nomor invoice bisa dilihat setelah checkout berhasil atau di halaman
                                <a href="{{ route('orders.track') }}" class="text-success fw-semibold">Pesanan Saya</a>.
                            </p>
                        </div>
                    </div>
                @elseif (! $order)
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-0" role="alert">
                        <i class="bi bi-exclamation-circle-fill fs-5" aria-hidden="true"></i>
                        <div>Invoice <strong>{{ request('invoice') }}</strong> tidak ditemukan. Periksa kembali nomor invoice-mu.</div>
                    </div>
                @else
                    {{-- Ringkasan pesanan --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="text-muted small d-block">Invoice</span>
                                <span class="fw-bold text-dark font-mono">{{ $order->invoice_number }}</span>
                            </div>
                            <span class="orca-status {{ $status[1] }}">
                                <i class="bi {{ $status[2] }}" aria-hidden="true"></i> {{ $status[0] }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3 small mb-3">
                                <div class="col-sm-4">
                                    <span class="text-muted d-block">Pemesan</span>
                                    <strong class="text-dark text-break">{{ $order->customer_name }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted d-block">Status Pesanan</span>
                                    <strong class="text-dark">{{ $order->status_label }}</strong>
                                </div>
                                <div class="col-sm-4">
                                    <span class="text-muted d-block">Total Tagihan</span>
                                    <strong class="text-success fs-5">{{ $rupiah($order->grand_total) }}</strong>
                                </div>
                            </div>

                            <div class="table-responsive border rounded-3">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Produk</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end pe-3">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr>
                                                <td class="ps-3 text-break">{{ $item->product->name ?? 'Produk tidak tersedia' }}</td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-end pe-3 text-nowrap">{{ $rupiah($item->subtotal) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if (($payment->status ?? null) === 'rejected' && $payment->notes)
                                <div class="alert alert-danger small mt-3 mb-0">
                                    <strong>Catatan admin:</strong> {{ $payment->notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Form unggah bukti --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-3 px-4">
                            <h2 class="h6 fw-bold mb-0 text-dark">
                                {{ $payment?->payment_proof ? 'Unggah Ulang Bukti Transfer' : 'Unggah Bukti Transfer' }}
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            @if (! $canUpload)
                                <p class="text-muted small mb-0">
                                    {{ $order->status === 'cancelled'
                                        ? 'Pesanan ini sudah dibatalkan, jadi tidak perlu mengunggah bukti transfer.'
                                        : 'Pembayaran untuk invoice ini sudah diverifikasi lunas. Terima kasih!' }}
                                </p>
                            @else
                                <form action="{{ route('payment.confirm.store') }}" method="POST" enctype="multipart/form-data" id="proof-form">
                                    @csrf
                                    <input type="hidden" name="invoice_number" value="{{ $order->invoice_number }}">

                                    <label class="form-label">Metode Pembayaran</label>
                                    <div class="row g-2 mb-3">
                                        @foreach (['bank_transfer' => ['Transfer Bank', 'bi-bank'], 'qris' => ['QRIS', 'bi-qr-code']] as $value => [$label, $icon])
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="payment_method" id="pm-{{ $value }}" value="{{ $value }}"
                                                       @checked(old('payment_method', $payment->payment_method ?? 'bank_transfer') === $value)>
                                                <label class="btn btn-outline-success w-100 rounded-3 py-2" for="pm-{{ $value }}">
                                                    <i class="bi {{ $icon }} me-1" aria-hidden="true"></i> {{ $label }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('payment_method') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                                    <label for="payment_proof" class="form-label">Foto Bukti Transfer</label>
                                    <input type="file" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png,image/webp"
                                           class="form-control @error('payment_proof') is-invalid @enderror" required>
                                    @error('payment_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>

                                    <img id="proof-preview" src="{{ $payment?->payment_proof ? asset('storage/' . $payment->payment_proof) : '' }}"
                                         alt="Pratinjau bukti transfer" class="orca-proof-preview mt-3 {{ $payment?->payment_proof ? '' : 'd-none' }}">

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="btn-proof" class="btn btn-primary rounded-pill px-4 py-2">
                                            <i class="bi bi-cloud-arrow-up me-1" aria-hidden="true"></i> Kirim Bukti Transfer
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('payment_proof');
        var preview = document.getElementById('proof-preview');
        var form = document.getElementById('proof-form');
        if (!input || !form) return;

        // Pratinjau foto sebelum dikirim
        input.addEventListener('change', function () {
            var file = input.files[0];
            if (!file) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });

        // Cegah kirim dobel
        form.addEventListener('submit', function () {
            var btn = document.getElementById('btn-proof');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Mengunggah...';
        });
    });
</script>
@endpush
