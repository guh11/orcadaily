<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Products;
use App\Models\Promotion;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    private function resolveActivePromotion(Products $product, int $qty, ?int $preferredPromoId = null, bool $lock = false): ?Promotion
    {
        $query = Promotion::running()->where('product_id', $product->id);
        if ($lock) {
            $query->lockForUpdate();
        }

        $promos = $query->get()->filter(fn (Promotion $promo) => $promo->remaining_stock >= $qty);
        if ($promos->isEmpty()) {
            return null;
        }

        if ($preferredPromoId) {
            $preferred = $promos->firstWhere('id', $preferredPromoId);
            if ($preferred) {
                return $preferred;
            }
        }

        return $promos->sortBy('promo_price')->first();
    }
    private function isAdminUser(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function syncCart(Request $request)
    {
        if ($this->isAdminUser()) {
            return response()->json(['ok' => false, 'message' => 'Akun Admin tidak dapat melakukan pemesanan.'], 403);
        }

        $rawItems = $request->input('items', []);
        if (!is_array($rawItems)) {
            $rawItems = [];
        }

        $cart = [];

        foreach ($rawItems as $entry) {
            if (!is_array($entry)) {
                continue;
            }

            $rawId = (string) ($entry['id'] ?? '');
            $qty = max(1, min(99, (int) ($entry['qty'] ?? 1)));
            $product = null;
            $promotionId = null;

            if (str_starts_with($rawId, 'promo-')) {
                $promoId = (int) substr($rawId, 6);
                $promo = Promotion::with('product')->find($promoId);
                if ($promo && $promo->product && $promo->product->is_active && $promo->product->stock > 0) {
                    $product = $promo->product;
                    if ($promo->status === 'Berjalan') {
                        $promotionId = $promo->id;
                    }
                }
            } else {
                $productId = str_starts_with($rawId, 'prod-')
                    ? (int) substr($rawId, 5)
                    : (int) $rawId;

                if ($productId > 0) {
                    $product = Products::where('is_active', true)
                        ->where('stock', '>', 0)
                        ->find($productId);
                }
            }

            if (!$product) {
                continue;
            }

            $pid = $product->id;
            $existingQty = $cart[$pid]['qty'] ?? 0;
            $mergedQty = min((int) $product->stock, 99, $existingQty + $qty);

            $cart[$pid] = [
                'product_id'   => $pid,
                'qty'          => $mergedQty,
                'promotion_id' => $promotionId ?? ($cart[$pid]['promotion_id'] ?? null),
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'ok'    => true,
            'count' => collect($cart)->sum('qty'),
        ]);
    }

    public function checkout()
    {
        if ($this->isAdminUser()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun Admin tidak dapat melakukan pemesanan.');
        }

        $sessionCart = session('cart', []);
        $cartItems = collect();
        $promoSavings = 0;

        if (!empty($sessionCart)) {
            $productIds = collect($sessionCart)->pluck('product_id')->filter()->unique()->values();
            $productsById = Products::whereIn('id', $productIds)
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->get()
                ->keyBy('id');

            foreach ($sessionCart as $entry) {
                $product = $productsById->get($entry['product_id'] ?? null);
                if (!$product) {
                    continue;
                }

                $qty = max(1, min((int) $product->stock, 99, (int) ($entry['qty'] ?? 1)));
                $preferredPromoId = !empty($entry['promotion_id']) ? (int) $entry['promotion_id'] : null;
                $promo = $this->resolveActivePromotion($product, $qty, $preferredPromoId);

                $originalPrice = (float) $product->price;
                $unitPrice = $promo ? (float) $promo->promo_price : $originalPrice;

                if ($unitPrice < $originalPrice) {
                    $promoSavings += ($originalPrice - $unitPrice) * $qty;
                }

                $cartItems->push([
                    'product'        => $product,
                    'product_id'     => $product->id,
                    'qty'            => $qty,
                    'original_price' => $originalPrice,
                    'unit_price'     => $unitPrice,
                    'subtotal'       => $unitPrice * $qty,
                    'promotion'      => $promo,
                ]);
            }
        }

        $products = Products::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(function (Products $product) {
                $promo = $this->resolveActivePromotion($product, 1);
                $product->active_promo = $promo;
                $product->effective_price = $promo ? (float) $promo->promo_price : (float) $product->price;
                return $product;
            });

        $activeVouchers = Voucher::available()
            ->orderBy('min_purchase')
            ->get();

        $appliedVoucher = null;
        $savedCode = old('voucher_code', session('checkout_voucher'));
        if ($savedCode) {
            $voucher = Voucher::where('code', strtoupper(trim((string) $savedCode)))->first();
            if ($voucher && $voucher->is_active && !$voucher->valid_until->isPast() && $voucher->remaining_quota > 0) {
                $appliedVoucher = $voucher;
            }
        }

        return view('orders.checkout', compact('products', 'cartItems', 'promoSavings', 'activeVouchers', 'appliedVoucher'));
    }

    public function applyVoucher(Request $request)
    {
        if ($request->boolean('remove')) {
            session()->forget('checkout_voucher');
            return response()->json(['ok' => true, 'removed' => true]);
        }

        $code = strtoupper(trim((string) $request->input('code', '')));
        $subtotal = max(0, (float) $request->input('subtotal', 0));

        if ($code === '') {
            return response()->json([
                'ok'      => false,
                'message' => 'Masukkan kode voucher terlebih dahulu.',
            ], 422);
        }

        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return response()->json([
                'ok'      => false,
                'message' => 'Kode voucher tidak ditemukan.',
            ], 422);
        }

        if (!$voucher->is_active) {
            return response()->json([
                'ok'      => false,
                'message' => 'Voucher sedang tidak aktif.',
            ], 422);
        }

        if ($voucher->valid_until->isPast()) {
            return response()->json([
                'ok'      => false,
                'message' => 'Voucher sudah kedaluwarsa.',
            ], 422);
        }

        if ($voucher->remaining_quota <= 0) {
            return response()->json([
                'ok'      => false,
                'message' => 'Kuota pemakaian voucher sudah habis.',
            ], 422);
        }

        if ($subtotal < (float) $voucher->min_purchase) {
            return response()->json([
                'ok'      => false,
                'message' => 'Minimal belanja untuk voucher ini Rp ' . number_format($voucher->min_purchase, 0, ',', '.') . '.',
            ], 422);
        }

        $discountAmount = $voucher->discountFor($subtotal);
        session(['checkout_voucher' => $voucher->code]);

        return response()->json([
            'ok'      => true,
            'message' => 'Voucher ' . $voucher->code . ' berhasil diterapkan!',
            'voucher' => [
                'code'            => $voucher->code,
                'description'     => $voucher->description,
                'label'           => $voucher->label,
                'discount_type'   => $voucher->discount_type,
                'discount_value'  => (float) $voucher->discount_value,
                'min_purchase'    => (float) $voucher->min_purchase,
                'max_discount'    => $voucher->max_discount !== null ? (float) $voucher->max_discount : null,
                'discount_amount' => $discountAmount,
            ],
        ]);
    }

    public function store(Request $request)
    {
        if ($this->isAdminUser()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun Admin tidak dapat melakukan pemesanan.');
        }

        $data = $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_email'   => 'required|email|max:255',
            'customer_phone'   => ['required', 'regex:/^[0-9+\- ]{9,15}$/'],
            'shipping_address' => 'required|string|max:500',
            'notes'            => 'nullable|string|max:500',
            'voucher_code'     => 'nullable|string|max:40',
            'qty'              => 'nullable|array',
            'qty.*'            => 'nullable|integer|min:0|max:99',
        ], [
            'customer_phone.regex' => 'Format No. HP tidak valid.',
        ]);

        $sessionCart = session('cart', []);

        // Ambil hanya produk dengan jumlah > 0 (kuncinya = id produk)
        $rawQty = $data['qty'] ?? collect($sessionCart)->mapWithKeys(fn ($item, $pid) => [$pid => $item['qty'] ?? 0])->all();

        $wanted = collect($rawQty)
            ->map(fn ($q) => (int) $q)
            ->filter(fn ($q) => $q > 0);

        if ($wanted->isEmpty()) {
            return back()->withInput()->withErrors(['qty' => 'Pilih minimal 1 produk.']);
        }

        try {
            $order = DB::transaction(function () use ($data, $wanted, $sessionCart) {
                // Harga dan stok selalu dibaca dari database, bukan dari form
                $products = Products::whereIn('id', $wanted->keys())
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $items = [];
                $total = 0;

                foreach ($wanted as $id => $qty) {
                    $product = $products->get($id);

                    if (!$product) {
                        throw new \RuntimeException('Ada produk yang tidak tersedia lagi.');
                    }
                    if ($product->stock < $qty) {
                        throw new \RuntimeException("Stok {$product->name} tidak cukup (sisa {$product->stock}).");
                    }

                    $preferredPromoId = !empty($sessionCart[$id]['promotion_id']) ? (int) $sessionCart[$id]['promotion_id'] : null;
                    $promo = $this->resolveActivePromotion($product, $qty, $preferredPromoId, true);

                    $unitPrice = $promo ? (float) $promo->promo_price : (float) $product->price;
                    if ($promo) {
                        $promo->increment('sold_count', $qty);
                    }

                    $subtotal = $unitPrice * $qty;
                    $items[] = [
                        'product'    => $product,
                        'quantity'   => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal'   => $subtotal,
                    ];
                    $total += $subtotal;
                }

                // Validasi dan hitung potongan voucher secara aman di server
                $voucherDiscount = 0;
                $appliedVoucherCode = null;
                $rawVoucherCode = strtoupper(trim((string) ($data['voucher_code'] ?? '')));

                if ($rawVoucherCode !== '') {
                    $voucher = Voucher::where('code', $rawVoucherCode)->lockForUpdate()->first();

                    if (!$voucher || !$voucher->is_active) {
                        throw new \InvalidArgumentException('Kode voucher tidak valid atau tidak aktif.');
                    }
                    if ($voucher->valid_until->isPast()) {
                        throw new \InvalidArgumentException('Kode voucher sudah kedaluwarsa.');
                    }
                    if ($voucher->remaining_quota <= 0) {
                        throw new \InvalidArgumentException('Kuota voucher sudah habis.');
                    }
                    if ($total < (float) $voucher->min_purchase) {
                        throw new \InvalidArgumentException('Minimal belanja untuk voucher ' . $voucher->code . ' adalah Rp ' . number_format($voucher->min_purchase, 0, ',', '.') . '.');
                    }

                    $voucherDiscount = $voucher->discountFor($total);
                    $appliedVoucherCode = $voucher->code;
                    $voucher->increment('used_count');
                }

                $shippingFee = 0; // ongkir belum dihitung, nanti bisa disepakati kelompok
                $grandTotal = max(0, $total - $voucherDiscount) + $shippingFee;

                $orderPayload = [
                    'invoice_number'   => Order::generateInvoiceNumber(),
                    'user_id'          => auth()->id(), // kosong kalau guest
                    'customer_name'    => $data['customer_name'],
                    'customer_email'   => $data['customer_email'],
                    'customer_phone'   => $data['customer_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'notes'            => $data['notes'] ?? null,
                    'total_amount'     => $total,
                    'shipping_fee'     => $shippingFee,
                    'grand_total'      => $grandTotal,
                    'status'           => 'pending',
                ];

                if ($appliedVoucherCode !== null && Schema::hasColumn('orders', 'voucher_code')) {
                    $orderPayload['voucher_code'] = $appliedVoucherCode;
                }
                if (Schema::hasColumn('orders', 'discount_amount')) {
                    $orderPayload['discount_amount'] = $voucherDiscount;
                }

                $order = Order::create($orderPayload);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item['product']->id,
                        'quantity'   => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal'   => $item['subtotal'],
                    ]);

                    // Kurangi stok produk
                    $item['product']->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['voucher_code' => $e->getMessage()]);
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['qty' => $e->getMessage()]);
        }

        // Kosongkan keranjang dan voucher di session hanya setelah order berhasil disimpan
        session()->forget(['cart', 'checkout_voucher']);

        return redirect()
            ->route('orders.success')
            ->with('invoice', $order->invoice_number)
            ->with('clear_cart', true);
    }

    public function success()
    {
        if (!session('invoice')) {
            return redirect('/checkout');
        }

        return view('orders.success', ['invoice' => session('invoice')]);
    }
    public function track(Request $request)
    {
        if ($this->isAdminUser()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun Admin tidak memiliki akses ke halaman pesanan pelanggan.');
        }

        $order = null;
        $searched = false;

        if ($request->filled('invoice') && $request->filled('phone')) {
            $searched = true;

            // Harus cocok dua-duanya: invoice + No. HP
            $order = Order::with(['items.product', 'payment'])
                ->where('invoice_number', strtoupper(trim($request->invoice)))
                ->where('customer_phone', trim($request->phone))
                ->first();
        }

        $myOrders = collect();
        if (auth()->check()) {
            $user = auth()->user();
            $myOrders = Order::with(['items.product', 'payment'])
                ->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                    if (! empty($user->email)) {
                        $query->orWhere('customer_email', $user->email);
                    }
                })
                ->latest()
                ->get();
        }

        return view('orders.track', compact('order', 'searched', 'myOrders'));
    }

    public function cancel(Request $request, Order $order)
    {
        if ($this->isAdminUser()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun Admin tidak dapat membatalkan pesanan dari halaman pelanggan.');
        }

        $phone = trim((string) $request->phone);

        // No. HP harus cocok, sama seperti waktu melacak
        if ($order->customer_phone !== $phone) {
            abort(403);
        }

        $back = '/lacak-pesanan?' . http_build_query([
            'invoice' => $order->invoice_number,
            'phone'   => $phone,
        ]);

        if ($order->status !== 'pending') {
            return redirect($back)
                ->with('error', 'Pesanan sudah diproses, tidak bisa dibatalkan. Silakan hubungi admin.');
        }

        DB::transaction(function () use ($order) {
            // Kembalikan stok produk
            foreach ($order->items as $item) {
                Products::where('id', $item->product_id)->increment('stock', $item->quantity);
            }

            $order->update(['status' => 'cancelled']);
        });

        return redirect($back)->with('success', 'Pesanan berhasil dibatalkan.');
    }
}