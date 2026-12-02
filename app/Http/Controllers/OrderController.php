<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $products = Products::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('orders.checkout', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_email'   => 'required|email|max:255',
            'customer_phone'   => ['required', 'regex:/^[0-9+\- ]{9,15}$/'],
            'shipping_address' => 'required|string|max:500',
            'notes'            => 'nullable|string|max:500',
            'qty'              => 'required|array',
            'qty.*'            => 'nullable|integer|min:0|max:99',
        ], [
            'customer_phone.regex' => 'Format No. HP tidak valid.',
        ]);

        // Ambil hanya produk dengan jumlah > 0 (kuncinya = id produk)
        $wanted = collect($data['qty'])
            ->map(fn ($q) => (int) $q)
            ->filter(fn ($q) => $q > 0);

        if ($wanted->isEmpty()) {
            return back()->withInput()->withErrors(['qty' => 'Pilih minimal 1 produk.']);
        }

        try {
            $order = DB::transaction(function () use ($data, $wanted) {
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

                    $subtotal = $product->price * $qty;
                    $items[] = [
                        'product'    => $product,
                        'quantity'   => $qty,
                        'unit_price' => $product->price,
                        'subtotal'   => $subtotal,
                    ];
                    $total += $subtotal;
                }

                $shippingFee = 0; // ongkir belum dihitung, nanti bisa disepakati kelompok

                $order = Order::create([
                    'invoice_number'   => Order::generateInvoiceNumber(),
                    'user_id'          => auth()->id(), // kosong kalau guest
                    'customer_name'    => $data['customer_name'],
                    'customer_email'   => $data['customer_email'],
                    'customer_phone'   => $data['customer_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'notes'            => $data['notes'] ?? null,
                    'total_amount'     => $total,
                    'shipping_fee'     => $shippingFee,
                    'grand_total'      => $total + $shippingFee,
                    'status'           => 'pending',
                ]);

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
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['qty' => $e->getMessage()]);
        }

        return redirect()->route('orders.success')->with('invoice', $order->invoice_number);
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
        $order = null;
        $searched = false;

        if ($request->filled('invoice') && $request->filled('phone')) {
            $searched = true;

            // Harus cocok dua-duanya: invoice + No. HP
            $order = Order::with('items.product')
                ->where('invoice_number', strtoupper(trim($request->invoice)))
                ->where('customer_phone', trim($request->phone))
                ->first();
        }

        return view('orders.track', compact('order', 'searched'));
    }

    public function cancel(Request $request, Order $order)
    {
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