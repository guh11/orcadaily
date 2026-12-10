@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@push('styles')
<style>
    .pay-wrap { max-width: 1140px; margin: 0 auto; }
    .pay-card { background: #fff; border: 1px solid #e8eceb; border-radius: 16px; margin-bottom: 16px; }
    .pay-head { padding: 14px 18px; border-bottom: 1px solid #e8eceb; font-weight: 700; display: flex; align-items: center; gap: 8px; }
    .pay-body { padding: 18px; }
    .pay-note { font-size: 13px; color: #6b7b76; }
    .pay-label { display: block; font-weight: 600; margin-bottom: 6px; }
    .pay-input { display: block; width: 100%; padding: 10px 14px; border: 1px solid #d5e0dc; border-radius: 12px; background: #fff; }
    .pay-input:focus { outline: none; border-color: #0c6b58; box-shadow: 0 0 0 3px rgba(12,107,88,.12); }
    .pay-status { display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: 700; font-size: 13px; }
    .st-unpaid { background: #eef1f0; color: #4b5b56; }
    .st-waiting_verification { background: #fff3cd; color: #7a5b00; }
    .st-paid { background: #d1f2e0; color: #0b5a3a; }
    .st-rejected { background: #fde2e2; color: #9b1c1c; }
    .pay-steps { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .pay-step { flex: 1; min-width: 140px; background: #f4f9f7; border-radius: 12px; padding: 10px 14px; font-size: 13px; }
    .pay-step b { color: #0c6b58; }
    .method-tabs { display: flex; gap: 10px; margin-bottom: 14px; }
    .method-tabs label { flex: 1; cursor: pointer; margin: 0; }
    .method-tabs input { position: absolute; opacity: 0; }
    .method-tabs span { display: block; text-align: center; padding: 12px; border: 1px solid #d5e0dc; border-radius: 12px; font-weight: 600; }
    .method-tabs input:checked + span { border-color: #0c6b58; background: #e6f2ef; color: #0c6b58; box-shadow: 0 0 0 3px rgba(12,107,88,.12); }
    .dest-box { background: #f4f9f7; border-radius: 12px; padding: 16px; }
    .dest-number { font-size: 24px; font-weight: 800; letter-spacing: 1px; color: #0c6b58; }
    .qr-fake { width: 180px; height: 180px; margin: 0 auto; border: 8px solid #111; border-radius: 8px;
        background: repeating-conic-gradient(#111 0% 25%, #fff 0% 50%) 0 0 / 24px 24px; }
    .pay-proof { max-width: 100%; max-height: 260px; border-radius: 12px; border: 1px solid #e8eceb; }
    .pay-total { font-size: 24px; font-weight: 800; color: #0c6b58; }

    @media (max-width: 575.98px) {
        .pay-head { padding: 12px 14px; }
        .pay-body { padding: 14px; }
        .pay-step { min-width: calc(50% - 4px); padding: 8px 12px; }
        .method-tabs { gap: 8px; }
        .method-tabs span { padding: 10px 6px; }
        .dest-number { font-size: 20px; }
        .pay-total { font-size: 20px; }
    }
</style>
@endpush

@section('content')
@php
    $statusLabel = [
        'unpaid'               => 'Belum dibayar',
        'waiting_verification' => 'Menunggu verifikasi',
        'paid'                 => 'Lunas',
        'rejected'             => 'Ditolak',
    ];
    $payment = $order?->payment;
    $currentStatus = $payment->status ?? 'unpaid';
    $selected = old('payment_method', $payment->payment_method ?? 'bank_transfer');
@endphp

<div class="pay-wrap">
    <div class="mb-3 mb-lg-4">
        <h3 class="fs-3 fw-bold mb-1">Konfirmasi Pembayaran</h3>
        <div class="pay-note">Transfer sesuai total, lalu unggah bukti pembayaranmu di sini.</div>
    </div>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">
            @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul></div>
    @endif
        @if (!$order)
        @auth
        <div class="row g-3 g-lg-4">
        <div class="col-lg-6">
        <div class="pay-card">
            <div class="pay-head"><i class="bi bi-hourglass-split"></i> Menunggu Pembayaran
                <span class="badge bg-secondary ms-auto">{{ $pendingOrders->count() }}</span>
            </div>
            <div class="pay-body">
                @forelse ($pendingOrders as $o)
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 border-bottom">
                        <div>
                            <div class="fw-bold">{{ $o->invoice_number }}</div>
                            <div class="pay-note">
                                {{ $o->items->count() }} item · Rp {{ number_format($o->grand_total, 0, ',', '.') }}
                                · Batas bayar {{ $o->created_at->copy()->addHours(24)->format('d M H:i') }}
                            </div>
                        </div>
                        <a href="{{ route('payment.confirm', ['invoice' => $o->invoice_number]) }}"
                           class="btn btn-primary btn-sm rounded-pill px-3">Bayar</a>
                    </div>
                @empty
                    <div class="pay-note">Tidak ada pesanan yang menunggu pembayaran.</div>
                @endforelse
            </div>
        </div>
        </div>

        <div class="col-lg-6">
        <div class="pay-card">
            <div class="pay-head"><i class="bi bi-clock-history"></i> Riwayat Pembayaran
                <span class="badge bg-secondary ms-auto">{{ $historyOrders->count() }}</span>
            </div>
            <div class="pay-body">
                @forelse ($historyOrders as $o)
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 border-bottom">
                        <div>
                            <div class="fw-bold">{{ $o->invoice_number }}</div>
                            <div class="pay-note">
                                {{ $o->created_at->format('d M Y H:i') }} · Rp {{ number_format($o->grand_total, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="pay-status st-{{ $o->payment->status }}">{{ $statusLabel[$o->payment->status] ?? $o->payment->status }}</span>
                    </div>
                @empty
                    <div class="pay-note">Belum ada riwayat pembayaran.</div>
                @endforelse
            </div>
        </div>
        </div>
        </div>
        @endauth

        @guest
        <div class="pay-card mx-auto" style="max-width: 640px;">
            <div class="pay-head"><i class="bi bi-search"></i> Cari Pesanan</div>
            <div class="pay-body">
                <div class="pay-note mb-3">Masuk ke akunmu untuk melihat pesanan yang belum dibayar, atau masukkan nomor invoice.</div>
                <form action="{{ route('payment.confirm') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="invoice" class="pay-input" placeholder="INV-20261201-0001" required>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Cari</button>
                </form>
            </div>
        </div>
        @endguest
    @endif

    @if ($order)
    <div class="pay-steps">
        <div class="pay-step"><b>1.</b> Pesanan dibuat</div>
        <div class="pay-step"><b>2.</b> Transfer / scan QRIS</div>
        <div class="pay-step"><b>3.</b> Unggah bukti</div>
        <div class="pay-step"><b>4.</b> Admin verifikasi</div>
    </div>
    <div class="row g-3 g-lg-4">
        {{-- KIRI: ringkasan + cara bayar --}}
        <div class="col-lg-5">
            <div class="pay-card">
                <div class="pay-head"><i class="bi bi-receipt"></i> Ringkasan Pesanan</div>
                <div class="pay-body">
                    @if ($order)
                        <div class="pay-note">Invoice</div>
                        <div class="fw-bold mb-2">{{ $order->invoice_number }}</div>
                        <span class="pay-status st-{{ $currentStatus }} mb-3">{{ $statusLabel[$currentStatus] ?? $currentStatus }}</span>
                        <hr>
                        @foreach ($order->items as $item)
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $item->product->name ?? 'Produk' }} × {{ $item->quantity }}</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total dibayar</span>
                            <span class="pay-total">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>
                    @else
                        <div class="pay-note">Pesanan belum ditemukan. Buka halaman ini dari tombol "Bayar Sekarang" setelah checkout, atau tambahkan <code>?invoice=NOMOR_INVOICE</code> di alamat.</div>
                    @endif
                </div>
            </div>

            <div class="pay-card">
                <div class="pay-head"><i class="bi bi-wallet2"></i> Cara Bayar</div>
                <div class="pay-body">
                    <div class="method-tabs">
                        <label><input type="radio" name="tab_method" value="bca" @checked($selected !== 'qris')><span>BCA</span></label>
                        <label><input type="radio" name="tab_method" value="mandiri"><span>Mandiri</span></label>
                        <label><input type="radio" name="tab_method" value="qris" @checked($selected === 'qris')><span>QRIS</span></label>
                    </div>

                    {{-- CONTOH: ganti dengan data asli sebelum final --}}
                                       <div id="dest-bca" class="dest-box">
                        <div class="pay-note">Bank BCA (data contoh)</div>
                        <div class="dest-number">12345678</div>
                        <div class="pay-note">a.n. Orca Daily (contoh)</div>
                    </div>
                    <div id="dest-mandiri" class="dest-box" style="display:none">
                        <div class="pay-note">Bank Mandiri (data contoh)</div>
                        <div class="dest-number">87654321</div>
                        <div class="pay-note">a.n. Orca Daily (contoh)</div>
                    </div>
                    <div id="dest-qris" class="dest-box text-center" style="display:none">
                        <div class="qr-fake mb-2"></div>
                        <div class="pay-note">QRIS contoh (bukan QR asli)</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: form unggah --}}
        <div class="col-lg-7">
            @if ($payment && $payment->status === 'rejected')
                <div class="alert alert-danger">
                    Bukti pembayaran sebelumnya ditolak. Silakan unggah ulang bukti yang benar.
                    @if ($payment->notes) <div class="mt-1"><strong>Catatan admin:</strong> {{ $payment->notes }}</div> @endif
                </div>
            @endif

            <div class="pay-card">
                <div class="pay-head"><i class="bi bi-upload"></i> {{ $payment ? 'Unggah ulang bukti pembayaran' : 'Unggah bukti pembayaran' }}</div>
                <div class="pay-body">
                    @if ($payment && $payment->status === 'paid')
                        <div class="text-success fw-semibold">Pembayaran sudah diverifikasi lunas. Terima kasih!</div>
                    @else
                    <form action="{{ route('payment.confirm.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="pay-label">Nomor Invoice</label>
                            <input type="text" name="invoice_number" class="pay-input"
                                   value="{{ old('invoice_number', $order->invoice_number ?? request('invoice')) }}"
                                   placeholder="INV-20261201-0001" required>
                        </div>
                        <div class="mb-3">
                            <label class="pay-label">Metode yang kamu pakai</label>
                            <select name="payment_method" id="payment_method" class="pay-input" required>
                                <option value="bank_transfer" @selected($selected !== 'qris')>Transfer Bank</option>
                                <option value="qris" @selected($selected === 'qris')>QRIS</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="pay-label">Foto Bukti Pembayaran</label>
                            <input type="file" name="payment_proof" id="payment_proof" class="pay-input"
                                   accept="image/jpeg,image/png,image/webp" required>
                            <div class="pay-note mt-1">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            <img id="proof-preview" class="pay-proof mt-2" style="display:none" alt="Pratinjau">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                            <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                    @endif

                    @if ($payment && $payment->payment_proof)
                        <hr>
                        <div class="pay-note mb-2">Bukti yang sudah terkirim</div>
                        <img src="{{ asset('storage/' . $payment->payment_proof) }}" alt="Bukti pembayaran" class="pay-proof">
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    (function () {
        const tabs = document.querySelectorAll('input[name="tab_method"]');
                const bca = document.getElementById('dest-bca');
        const mandiri = document.getElementById('dest-mandiri');
        const qris = document.getElementById('dest-qris');
        const select = document.getElementById('payment_method');
            if (!select) return;
        function show(v) {
            bca.style.display = v === 'bca' ? 'block' : 'none';
            mandiri.style.display = v === 'mandiri' ? 'block' : 'none';
            qris.style.display = v === 'qris' ? 'block' : 'none';
            // controller hanya menerima bank_transfer atau qris
            if (select) select.value = v === 'qris' ? 'qris' : 'bank_transfer';
        }
        tabs.forEach(t => t.addEventListener('change', () => show(t.value)));
        const checked = document.querySelector('input[name="tab_method"]:checked');
        show(checked ? checked.value : 'bca');

        const file = document.getElementById('payment_proof');
        const prev = document.getElementById('proof-preview');
        if (file) file.addEventListener('change', () => {
            const f = file.files[0];
            if (!f) { prev.style.display = 'none'; return; }
            prev.src = URL.createObjectURL(f);
            prev.style.display = 'block';
        });
    })();
</script>
@endsection