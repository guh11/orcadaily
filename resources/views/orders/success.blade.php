@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body p-4 p-md-5">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 72px; height: 72px; background: #E8F5EE; color: #0F5132;">
                    <i class="bi bi-check-lg fs-1" aria-hidden="true"></i>
                </div>
                <h1 class="fs-3 fw-bold text-dark mb-2">Pesanan Berhasil Dibuat!</h1>
                <p class="text-muted mb-4">Simpan nomor invoice ini untuk melacak dan mengonfirmasi pembayaran pesananmu.</p>

                <div class="d-flex align-items-center justify-content-between gap-2 rounded-3 border px-3 py-2 mb-4 mx-auto"
                     style="max-width: 360px; background: #F4FBF8;">
                    <span id="invoice-code" class="fw-bold fs-5 text-success font-mono text-break">{{ $invoice }}</span>
                    <button type="button" id="btn-copy-invoice" class="btn btn-sm btn-outline-success rounded-pill px-3 flex-shrink-0">
                        <i class="bi bi-clipboard me-1" aria-hidden="true"></i><span>Salin</span>
                    </button>
                </div>

                {{-- Langkah selanjutnya --}}
                <ol class="text-start small text-muted mx-auto mb-4 ps-3" style="max-width: 360px;">
                    <li class="mb-1">Transfer sesuai total tagihan via QRIS / BCA / Mandiri.</li>
                    <li class="mb-1">Unggah foto bukti transfer di halaman konfirmasi pembayaran.</li>
                    <li>Pantau status pesanan di halaman Pesanan Saya.</li>
                </ol>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                    <a href="{{ route('payment.confirm', ['invoice' => $invoice]) }}" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-receipt me-1" aria-hidden="true"></i> Konfirmasi Pembayaran
                    </a>
                    <a href="{{ route('orders.track', ['invoice' => $invoice]) }}" class="btn btn-outline-success rounded-pill px-4">
                        <i class="bi bi-truck me-1" aria-hidden="true"></i> Lacak Pesanan
                    </a>
                </div>
                <a href="{{ route('products.index') }}" class="d-inline-block small text-muted mt-3">Kembali belanja</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('clear_cart'))
            if (window.OrcaCart && typeof window.OrcaCart.clear === 'function') {
                window.OrcaCart.clear();
            } else {
                try { localStorage.removeItem('orca_daily_cart_v1'); } catch (e) {}
            }
        @endif

        // Salin nomor invoice
        var btn = document.getElementById('btn-copy-invoice');
        btn.addEventListener('click', function () {
            var code = document.getElementById('invoice-code').textContent.trim();
            navigator.clipboard?.writeText(code).then(function () {
                btn.querySelector('span').textContent = 'Tersalin';
                setTimeout(function () { btn.querySelector('span').textContent = 'Salin'; }, 2000);
            });
        });
    });
</script>
@endpush
