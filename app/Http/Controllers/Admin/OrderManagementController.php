<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderManagementController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('payment')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('invoice_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'payment']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
        ]);

        // Pesanan yang sudah dibatalkan stoknya sudah dikembalikan, jadi dikunci
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak bisa diubah statusnya.');
        }

        // Pesanan hanya boleh diselesaikan jika pembayaran sudah lunas/terverifikasi
        $order->loadMissing('payment');
        if ($data['status'] === 'completed' && (! $order->payment || $order->payment->status !== 'paid')) {
            return back()->with('error', 'Verifikasi pembayaran terlebih dahulu sebelum menyelesaikan pesanan.');
        }

        DB::transaction(function () use ($order, $data) {
            if ($data['status'] === 'cancelled') {
                $this->restoreStock($order);
            }

            $order->update(['status' => $data['status']]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $invoice = $order->invoice_number;

        DB::transaction(function () use ($order) {
            // Kalau belum dibatalkan, stok barangnya dikembalikan dulu
            if ($order->status !== 'cancelled') {
                $this->restoreStock($order);
            }

            $order->delete(); // item pesanan ikut terhapus (cascade)
        });

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan {$invoice} berhasil dihapus.");
    }

    public function nota(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.nota', compact('order'));
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            Products::where('id', $item->product_id)->increment('stock', $item->quantity);
        }
    }
}