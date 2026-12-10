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
