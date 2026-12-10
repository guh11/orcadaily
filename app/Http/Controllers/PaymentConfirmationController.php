<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentConfirmationController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun Admin tidak dapat mengakses halaman konfirmasi pembayaran pelanggan.');
        }

        $order = null;

        if ($request->filled('invoice')) {
            $order = Order::with(['payment', 'items.product'])
                ->where('invoice_number', trim($request->invoice))
                ->first();
        }

        return view('payment.confirm', compact('order'));
    }

    public function store(Request $request)
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun Admin tidak dapat mengirim konfirmasi pembayaran pelanggan.');
        }

        $request->validate([
            'invoice_number' => 'required|string|exists:orders,invoice_number',
            'payment_method' => 'required|in:bank_transfer,qris',
            'payment_proof'  => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'invoice_number.exists' => 'Nomor invoice tidak ditemukan di sistem Orca Daily.',
            'payment_proof.image'   => 'File bukti transfer harus berupa gambar (JPG, PNG, atau WEBP).',
            'payment_proof.max'     => 'Ukuran foto bukti transfer maksimal 2 MB.',
        ]);

        $order = Order::with('payment')
            ->where('invoice_number', trim($request->invoice_number))
            ->firstOrFail();

        if ($order->status === 'cancelled') {
            return back()->with('error', 'Pesanan ini telah dibatalkan atau kadaluwarsa.');
        }

        if ($order->payment && $order->payment->status === 'paid') {
            return back()->with('error', 'Pembayaran untuk invoice ini sudah diverifikasi lunas.');
        }

        // Hapus foto lama jika user mengunggah ulang bukti TF (misalnya setelah ditolak)
        if ($order->payment && $order->payment->payment_proof) {
            Storage::disk('public')->delete($order->payment->payment_proof);
        }

        $filePath = $request->file('payment_proof')->store('payment_proofs', 'public');

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => $request->payment_method,
                'payment_proof'  => $filePath,
                'status'         => 'waiting_verification',
                'notes'          => null,
                'paid_at'        => null,
            ]
        );

        return redirect()
            ->route('payment.confirm', ['invoice' => $order->invoice_number])
            ->with('success', 'Bukti transfer berhasil diunggah! Tim Orca Daily akan segera memverifikasi pembayaran Anda.');
    }
}