@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
<style>
    .co-card { background: #fff; border: 1px solid #e8eceb; border-radius: 16px; }
    .co-card .co-head {
        padding: 16px 20px; border-bottom: 1px solid #e8eceb;
        font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700;
    }
    .co-card .co-body { padding: 20px; }

    .product-card {
        background: #fff; border: 1px solid #e8eceb; border-radius: 16px;
        overflow: hidden; height: 100%; transition: border-color .2s, box-shadow .2s;
    }
    .product-card.active { border-color: #0F5132; box-shadow: 0 0 0 3px rgba(15, 81, 50, .15); }
    .product-thumb {
        height: 110px; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #E8F5EE, #F4FBF8); color: #0F5132; font-size: 42px;
    }
    .product-name { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; line-height: 1.3; }
    .product-price { color: #0F5132; font-weight: 700; }

    .qty-box {
        display: inline-flex; align-items: center;
        border: 1px solid #d5e0dc; border-radius: 999px; overflow: hidden; background: #fff;
    }
    .qty-box button {
        border: 0; background: #fff; width: 36px; height: 36px;
        font-size: 18px; line-height: 1; color: #0F5132;
    }
    .qty-box button:hover { background: #E8F5EE; }
    .qty-box input {
        width: 44px; border: 0; text-align: center; font-weight: 700;
        padding: 0; -moz-appearance: textfield; background: transparent;
    }
    .qty-box input::-webkit-outer-spin-button,
    .qty-box input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .qty-box input:focus { outline: none; }

    .summary-card { position: sticky; top: 96px; }
    @media (max-width: 991.98px) { .summary-card { position: static; } }
    .summary-empty { color: #8a9a95; text-align: center; padding: 16px 0; }
    .summary-total { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 22px; color: #0F5132; }
    .co-note { font-size: 13px; color: #6b7b76; }
    .cart-row {
        display: flex; align-items: center; justify-content: space-between; gap: 14px;
        padding: 14px; border: 1px solid #e8eceb; border-radius: 14px;
        background: #fff; transition: border-color .2s, box-shadow .2s;
    }
    .cart-row.active { border-color: #0F5132; box-shadow: 0 0 0 2px rgba(15, 81, 50, .12); }
    .cart-row-img {
        width: 72px; height: 72px; border-radius: 12px; object-fit: cover;
        flex-shrink: 0; background: #E8F5EE; border: 1px solid #e8eceb;
    }
    .summary-item-img {
        width: 44px; height: 44px; border-radius: 10px; object-fit: cover;
        flex-shrink: 0; background: #E8F5EE; border: 1px solid #e8eceb;
    }
    .promo-badge {
        display: inline-block; font-size: 11px; font-weight: 700;
        background: #E8F5EE; color: #0F5132; padding: 2px 8px; border-radius: 999px;
    }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h1 class="fs-2 fw-bold mb-1 text-dark">Checkout</h1>
    <div class="co-note">
        @if ($cartItems->isNotEmpty())
            Produk dari keranjangmu sudah siap. Lengkapi data pengiriman dan catatan untuk membuat pesanan.
        @else
            Tanpa perlu daftar akun. Pilih produk, isi data pengiriman, selesai.
        @endif
    </div>
</div>

<form action="{{ route('orders.store') }}" method="POST" id="checkout-form">
    @csrf
    <input type="hidden" name="voucher_code" id="voucher_code_input" value="{{ old('voucher_code', $appliedVoucher?->code ?? '') }}">
    <div class="row g-4">

        {{-- KIRI --}}
        <div class="col-lg-8">

            {{-- 1. Produk Pesanan --}}
            <div class="co-card mb-4">
                <div class="co-head d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span>
                        <i class="bi bi-bag me-2"></i>
                        {{ $cartItems->isNotEmpty() ? '1. Produk di Keranjang (' . $cartItems->sum('qty') . ' item)' : '1. Pilih Produk' }}
                    </span>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Menu Lain
                    </a>
                </div>
                <div class="co-body">
                    @if ($cartItems->isNotEmpty())
                        <div class="d-flex flex-column gap-3">
                            @foreach ($cartItems as $item)
                                @php
                                    $p = $item['product'];
                                    $qtyVal = (int) old('qty.' . $p->id, $item['qty']);
                                @endphp
                                <div class="cart-row product-card {{ $qtyVal > 0 ? 'active' : '' }}"
                                     data-id="{{ $p->id }}"
                                     data-name="{{ $p->name }}"
                                     data-price="{{ (int) $item['unit_price'] }}"
                                     data-original-price="{{ (int) $item['original_price'] }}"
                                     data-img="{{ $p->image_url }}">
                                    <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                                        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="cart-row-img">
                                        <div class="min-w-0">
                                            <div class="product-name text-truncate">{{ $p->name }}</div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                                <span class="product-price">Rp {{ number_format($item['unit_price'], 0, ',', '.') }}</span>
                                                @if ($item['unit_price'] < $item['original_price'])
                                                    <span class="text-muted text-decoration-line-through small">
                                                        Rp {{ number_format($item['original_price'], 0, ',', '.') }}
                                                    </span>
                                                    <span class="promo-badge">{{ $item['promotion']?->type_label ?? 'Promo' }}</span>
                                                @endif
                                            </div>
                                            <div class="co-note mt-1">Stok tersedia: {{ $p->stock }}</div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
                                        <div class="qty-box">
                                            <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                                            <input type="number" name="qty[{{ $p->id }}]" class="qty-input"
                                                   value="{{ $qtyVal }}" min="0" max="{{ min($p->stock, 99) }}">
                                            <button type="button" data-step="1" aria-label="Tambah">+</button>
                                        </div>
                                        <div class="small fw-bold text-success item-subtotal">
                                            Rp {{ number_format($item['unit_price'] * $qtyVal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        @if ($products->isEmpty())
                            <div class="text-muted">Belum ada produk yang tersedia.</div>
                        @else
                            <div class="alert alert-success bg-opacity-10 border-success-subtle mb-3 py-2 px-3 small">
                                <i class="bi bi-cart3 me-1"></i>
                                Keranjang belanjamu masih kosong. Pilih produk di bawah ini atau jelajahi <a href="{{ route('products.index') }}" class="fw-semibold text-success">Katalog Menu</a>.
                            </div>
                        @endif

                        <div class="row g-3">
                            @foreach ($products as $p)
                            @php
                                $effPrice = $p->effective_price ?? $p->price;
                                $hasPromo = $effPrice < $p->price;
                            @endphp
                            <div class="col-sm-6">
                                <div class="product-card" data-id="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ (int) $effPrice }}" data-original-price="{{ (int) $p->price }}" data-img="{{ $p->image_url }}">
                                    <div class="product-thumb">
                                        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-100 h-100 object-fit-cover">
                                    </div>
                                    <div class="p-3">
                                        <div class="product-name">{{ $p->name }}</div>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="product-price">Rp {{ number_format($effPrice, 0, ',', '.') }}</span>
                                            @if ($hasPromo)
                                                <span class="text-muted text-decoration-line-through small">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                                                <span class="promo-badge">{{ $p->active_promo?->type_label ?? 'Promo' }}</span>
                                            @endif
                                        </div>
                                        <div class="co-note mb-3">Stok: {{ $p->stock }}</div>
                                        <div class="qty-box">
                                            <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                                            <input type="number" name="qty[{{ $p->id }}]" class="qty-input"
                                                   value="{{ old('qty.' . $p->id, 0) }}" min="0" max="{{ min($p->stock, 99) }}">
                                            <button type="button" data-step="1" aria-label="Tambah">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif

                    @error('qty')
                        <div class="text-danger small mt-3">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- 2. Data pemesan --}}
            <div class="co-card">
                <div class="co-head"><i class="bi bi-person me-2"></i>2. Data Pemesan</div>
                <div class="co-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="customer_name" name="customer_name" autocomplete="name" value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   placeholder="Contoh: Budi Santoso">
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="customer_email" class="form-label">Email</label>
                            <input type="email" id="customer_email" name="customer_email" autocomplete="email" value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                   class="form-control @error('customer_email') is-invalid @enderror"
                                   placeholder="nama@email.com">
                            @error('customer_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="customer_phone" class="form-label">No. HP / WhatsApp</label>
                            <input type="tel" id="customer_phone" name="customer_phone" autocomplete="tel" inputmode="tel" value="{{ old('customer_phone', auth()->user()->phone_number ?? '') }}"
                                   class="form-control @error('customer_phone') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx">
                            @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="co-note mt-1">Dipakai juga untuk melacak pesanan.</div>
                        </div>
                        <div class="col-12">
                            <label for="shipping_address" class="form-label">Alamat Pengiriman</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" autocomplete="street-address"
                                      class="form-control @error('shipping_address') is-invalid @enderror"
                                      placeholder="Jalan, nomor rumah, kelurahan, Batam">{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                            @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="notes" class="form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                            <textarea id="notes" name="notes" rows="2" class="form-control"
                                      placeholder="Contoh: tolong dikemas pakai es batu">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: ringkasan --}}
        <div class="col-lg-4">
            <div class="co-card summary-card">
                <div class="co-head"><i class="bi bi-receipt me-2"></i>Ringkasan Pesanan</div>
                <div class="co-body">
                    <div id="summary-empty" class="summary-empty">
                        <i class="bi bi-cart3 d-block fs-2 mb-1"></i>
                        Belum ada produk dipilih
                    </div>
                    <div id="summary-items" class="d-flex flex-column gap-2"></div>

                    <hr>
                    {{-- Input Kode Voucher --}}
                    <div class="mb-3">
                        <label for="voucher-input" class="form-label small fw-semibold mb-1">
                            <i class="bi bi-ticket-perforated me-1 text-success"></i>Kode Voucher
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="voucher-input"
                                   value="{{ old('voucher_code', $appliedVoucher?->code ?? '') }}"
                                   class="form-control text-uppercase"
                                   placeholder="Masukkan kode voucher">
                            <button type="button" id="btn-apply-voucher" class="btn btn-primary px-3">
                                Gunakan
                            </button>
                            <button type="button" id="btn-remove-voucher"
                                    class="btn btn-outline-danger px-2 {{ $appliedVoucher ? '' : 'd-none' }}"
                                    title="Hapus voucher" aria-label="Hapus voucher">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div id="voucher-feedback" class="small mt-1 {{ $errors->has('voucher_code') ? 'text-danger' : 'd-none' }}">
                            @error('voucher_code') {{ $message }} @enderror
                        </div>

                        @if ($activeVouchers->isNotEmpty())
                            <div class="mt-2">
                                <button type="button" id="toggle-voucher-list"
                                        class="btn btn-link btn-sm p-0 text-success text-decoration-none fw-semibold">
                                    <i class="bi bi-tags me-1"></i>Lihat voucher aktif ({{ $activeVouchers->count() }})
                                </button>
                                <div id="active-voucher-list" class="d-none mt-2 d-flex flex-column gap-1">
                                    @foreach ($activeVouchers as $v)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success text-start d-flex justify-content-between align-items-center voucher-pick-btn"
                                                data-voucher-pick="{{ $v->code }}">
                                            <span>
                                                <strong class="d-block">{{ $v->code }} &bull; {{ $v->label }}</strong>
                                                <small class="text-muted">Min. belanja Rp {{ number_format($v->min_purchase, 0, ',', '.') }}</small>
                                            </span>
                                            <span class="badge bg-success-subtle text-success">Pakai</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Subtotal</span>
                        <span id="summary-subtotal" class="fw-semibold">Rp 0</span>
                    </div>
                    <div id="promo-savings-row" class="d-flex justify-content-between align-items-center mb-1 text-success small {{ $promoSavings > 0 ? '' : 'd-none' }}">
                        <span>Hemat Promo</span>
                        <span id="summary-promo-savings" class="fw-semibold">-Rp {{ number_format($promoSavings, 0, ',', '.') }}</span>
                    </div>
                    <div id="voucher-discount-row" class="d-flex justify-content-between align-items-center mb-1 text-success small d-none">
                        <span>Diskon Voucher <span id="voucher-badge-code" class="fw-semibold"></span></span>
                        <span id="summary-voucher-discount" class="fw-semibold">-Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Jumlah item</span>
                        <span id="summary-count" class="fw-semibold">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pt-2 border-top">
                        <span class="fw-semibold">Total Akhir</span>
                        <span id="total" class="summary-total">Rp 0</span>
                    </div>

                    <button type="submit" id="btn-submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-bag-check me-1"></i> Buat Pesanan
                    </button>
                    <div class="co-note text-center mt-2">Pembayaran lewat transfer / QRIS setelah pesanan dibuat.</div>
                </div>
            </div>
        </div>

    </div>
</form>

@php
    $appliedVoucherData = $appliedVoucher ? [
        'code' => $appliedVoucher->code,
        'label' => $appliedVoucher->label,
        'discount_type' => $appliedVoucher->discount_type,
        'discount_value' => (float) $appliedVoucher->discount_value,
        'min_purchase' => (float) $appliedVoucher->min_purchase,
        'max_discount' => $appliedVoucher->max_discount !== null ? (float) $appliedVoucher->max_discount : null,
    ] : null;
@endphp

@push('scripts')
<script>
    (function () {
        // Fallback: jika user membuka /checkout langsung dan session kosong tapi localStorage berisi keranjang
        var hasServerCart = {{ $cartItems->isNotEmpty() ? 'true' : 'false' }};
        if (!hasServerCart && window.OrcaCart && window.OrcaCart.load().length > 0) {
            if (!sessionStorage.getItem('orca_checkout_synced_once')) {
                sessionStorage.setItem('orca_checkout_synced_once', '1');
                window.OrcaCart.sync().then(function () {
                    window.location.reload();
                });
                return;
            }
        } else if (hasServerCart) {
            sessionStorage.removeItem('orca_checkout_synced_once');
        }
    })();

    const cards = document.querySelectorAll('.product-card');
    const listEl = document.getElementById('summary-items');
    const emptyEl = document.getElementById('summary-empty');
    const subtotalEl = document.getElementById('summary-subtotal');
    const promoRowEl = document.getElementById('promo-savings-row');
    const promoSavingsEl = document.getElementById('summary-promo-savings');
    const voucherRowEl = document.getElementById('voucher-discount-row');
    const voucherBadgeCodeEl = document.getElementById('voucher-badge-code');
    const voucherDiscountEl = document.getElementById('summary-voucher-discount');
    const totalEl = document.getElementById('total');
    const countEl = document.getElementById('summary-count');

    const voucherInput = document.getElementById('voucher-input');
    const voucherHiddenInput = document.getElementById('voucher_code_input');
    const btnApplyVoucher = document.getElementById('btn-apply-voucher');
    const btnRemoveVoucher = document.getElementById('btn-remove-voucher');
    const voucherFeedback = document.getElementById('voucher-feedback');
    const toggleVoucherListBtn = document.getElementById('toggle-voucher-list');
    const activeVoucherListEl = document.getElementById('active-voucher-list');

    let activeVoucher = @json($appliedVoucherData);

    let currentSubtotal = 0;

    const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function clampFor(input, n) {
        const max = parseInt(input.max) || 99;
        return Math.min(max, Math.max(0, n));
    }

    function computeVoucherDiscount(subtotal, voucher) {
        if (!voucher || subtotal <= 0 || subtotal < (voucher.min_purchase || 0)) {
            return 0;
        }
        let disc = voucher.discount_type === 'percentage'
            ? subtotal * (voucher.discount_value / 100)
            : voucher.discount_value;
        if (voucher.max_discount !== null && voucher.max_discount !== undefined) {
            disc = Math.min(disc, voucher.max_discount);
        }
        return Math.min(Math.round(disc), subtotal);
    }

    function setVoucherFeedback(message, isError) {
        if (!message) {
            voucherFeedback.classList.add('d-none');
            voucherFeedback.textContent = '';
            return;
        }
        voucherFeedback.classList.remove('d-none', 'text-danger', 'text-success');
        voucherFeedback.classList.add(isError ? 'text-danger' : 'text-success');
        voucherFeedback.textContent = message;
    }

    function update() {
        let total = 0, promoSavings = 0, count = 0;
        listEl.innerHTML = '';

        cards.forEach(card => {
            const input = card.querySelector('.qty-input');
            const qty = clampFor(input, parseInt(input.value) || 0);
            const price = parseInt(card.dataset.price) || 0;
            const originalPrice = parseInt(card.dataset.originalPrice) || price;
            const subtotal = qty * price;

            card.classList.toggle('active', qty > 0);
            const subLabel = card.querySelector('.item-subtotal');
            if (subLabel) {
                subLabel.textContent = rupiah(subtotal);
            }

            if (qty < 1) return;

            total += subtotal;
            if (originalPrice > price) {
                promoSavings += (originalPrice - price) * qty;
            }
            count += qty;

            const row = document.createElement('div');
            row.className = 'd-flex align-items-center justify-content-between gap-2 pb-2 border-bottom border-light-subtle';

            const left = document.createElement('div');
            left.className = 'd-flex align-items-center gap-2 min-w-0';

            if (card.dataset.img) {
                const img = document.createElement('img');
                img.src = card.dataset.img;
                img.alt = card.dataset.name;
                img.className = 'summary-item-img';
                left.appendChild(img);
            }

            const info = document.createElement('div');
            info.className = 'min-w-0';

            const title = document.createElement('div');
            title.className = 'fw-semibold small text-truncate';
            title.textContent = card.dataset.name;

            const meta = document.createElement('div');
            meta.className = 'co-note';
            if (originalPrice > price) {
                meta.innerHTML = qty + ' × <span class="text-decoration-line-through text-muted">' + rupiah(originalPrice) + '</span> <span class="text-success fw-semibold">' + rupiah(price) + '</span>';
            } else {
                meta.textContent = qty + ' × ' + rupiah(price);
            }

            info.append(title, meta);
            left.appendChild(info);

            const right = document.createElement('span');
            right.className = 'fw-semibold text-nowrap small';
            right.textContent = rupiah(subtotal);

            row.append(left, right);
            listEl.appendChild(row);
        });

        currentSubtotal = total;

        const voucherDiscount = computeVoucherDiscount(total, activeVoucher);
        const grandTotal = Math.max(0, total - voucherDiscount);

        if (activeVoucher) {
            if (total > 0 && total < (activeVoucher.min_purchase || 0)) {
                setVoucherFeedback('Minimal belanja ' + rupiah(activeVoucher.min_purchase) + ' untuk voucher ' + activeVoucher.code + '.', true);
            }
            voucherHiddenInput.value = voucherDiscount > 0 ? activeVoucher.code : '';
            btnRemoveVoucher.classList.remove('d-none');
        } else {
            voucherHiddenInput.value = '';
            btnRemoveVoucher.classList.add('d-none');
        }

        emptyEl.style.display = count ? 'none' : 'block';
        subtotalEl.textContent = rupiah(total);
        promoRowEl.classList.toggle('d-none', promoSavings <= 0);
        promoSavingsEl.textContent = '-' + rupiah(promoSavings);

        voucherRowEl.classList.toggle('d-none', voucherDiscount <= 0);
        voucherBadgeCodeEl.textContent = activeVoucher ? '(' + activeVoucher.code + ')' : '';
        voucherDiscountEl.textContent = '-' + rupiah(voucherDiscount);

        totalEl.textContent = rupiah(grandTotal);
        countEl.textContent = count;
    }

    function applyVoucherCode(code) {
        const trimmed = (code || '').trim().toUpperCase();
        if (!trimmed) {
            setVoucherFeedback('Masukkan kode voucher terlebih dahulu.', true);
            return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        btnApplyVoucher.disabled = true;

        fetch('{{ route('orders.voucher.apply') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ code: trimmed, subtotal: currentSubtotal })
        })
        .then(res => res.json().then(body => ({ ok: res.ok, body })))
        .then(({ ok, body }) => {
            if (!ok || !body.ok) {
                activeVoucher = null;
                setVoucherFeedback(body.message || 'Kode voucher tidak valid.', true);
            } else {
                activeVoucher = body.voucher;
                voucherInput.value = body.voucher.code;
                setVoucherFeedback(body.message, false);
            }
            update();
        })
        .catch(() => {
            setVoucherFeedback('Gagal memeriksa voucher. Coba lagi.', true);
        })
        .finally(() => {
            btnApplyVoucher.disabled = false;
        });
    }

    if (btnApplyVoucher) {
        btnApplyVoucher.addEventListener('click', () => applyVoucherCode(voucherInput.value));
    }

    if (voucherInput) {
        voucherInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyVoucherCode(voucherInput.value);
            }
        });
    }

    if (btnRemoveVoucher) {
        btnRemoveVoucher.addEventListener('click', () => {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            activeVoucher = null;
            voucherInput.value = '';
            voucherHiddenInput.value = '';
            setVoucherFeedback('', false);
            fetch('{{ route('orders.voucher.apply') }}', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ remove: true })
            }).catch(() => {});
            update();
        });
    }

    if (toggleVoucherListBtn && activeVoucherListEl) {
        toggleVoucherListBtn.addEventListener('click', () => {
            activeVoucherListEl.classList.toggle('d-none');
        });
    }

    document.querySelectorAll('[data-voucher-pick]').forEach(btn => {
        btn.addEventListener('click', () => {
            const code = btn.getAttribute('data-voucher-pick');
            voucherInput.value = code;
            applyVoucherCode(code);
        });
    });

    cards.forEach(card => {
        const input = card.querySelector('.qty-input');

        card.querySelectorAll('[data-step]').forEach(btn => {
            btn.addEventListener('click', () => {
                input.value = clampFor(input, (parseInt(input.value) || 0) + parseInt(btn.dataset.step));
                update();
            });
        });

        input.addEventListener('input', update);
        input.addEventListener('change', () => {
            input.value = clampFor(input, parseInt(input.value) || 0);
            update();
        });
    });

    // Kunci tombol setelah diklik, biar pesanan nggak dobel
    document.getElementById('checkout-form').addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses...';
    });

    update();
</script>
@endpush
@endsection