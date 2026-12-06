<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('order')->latest();
// Filter status
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        // Filter metode (bank_transfer / qris)
        if ($request->filled('method') && $request->input('method') !== 'all') {
            $query->where('payment_method', $request->input('method'));
        }

        // Cari berdasarkan No. Invoice atau Nama Pemesan
        if ($request->filled('search')) {
            $keyword = $request->input('search');
            $query->whereHas('order', function ($q) use ($keyword) {
                $q->where('invoice_number', 'like', "%{$keyword}%")
                  ->orWhere('customer_name', 'like', "%{$keyword}%");
            });
        }

        $payments = $query->paginate(10)->withQueryString();

        $stats = [
            'all'                  => Payment::count(),
            'waiting_verification' => Payment::where('status', 'waiting_verification')->count(),
            'paid'                 => Payment::where('status', 'paid')->count(),
            'rejected'             => Payment::where('status', 'rejected')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:waiting_verification,paid,rejected',
            'notes'  => 'nullable|string|max:255',
        ]);

        $payment->status = $request->status;
        $payment->notes  = $request->notes;

        if ($request->status === 'paid') {
            $payment->paid_at = now();
            // Otomatis ubah status pesanan menjadi processing saat pembayaran valid
            if ($payment->order && $payment->order->status === 'pending') {
                $payment->order->update(['status' => 'processing']);
            }
        } else {
            $payment->paid_at = null;
            if ($payment->order && $payment->order->status === 'processing') {
                $payment->order->update(['status' => 'pending']);
            }
        }

        $payment->save();

        return back()->with('success', 'Status konfirmasi pembayaran berhasil diperbarui.');
    }

    // Hapus satu data bukti TF tidak valid / kadaluwarsa beserta file fotonya
    public function destroy(Payment $payment)
    {
        if ($payment->payment_proof && Storage::disk('public')->exists($payment->payment_proof)) {
            Storage::disk('public')->delete($payment->payment_proof);
        }

        if ($payment->order && $payment->status !== 'paid') {
            $payment->order->update(['status' => 'cancelled']);
        }

        $payment->delete();

        return back()->with('success', 'Data bukti transfer tidak valid/kadaluwarsa berhasil dihapus.');
    }

    // Bersihkan sekaligus seluruh bukti TF berstatus rejected atau unpaid > 24 jam
    public function cleanupExpired()
    {
        $invalidPayments = Payment::with('order')
            ->where('status', 'rejected')
            ->orWhere(function ($q) {
                $q->where('status', 'unpaid')
                  ->where('created_at', '<', now()->subHours(24));
            })
            ->get();

        $totalDeleted = 0;

        foreach ($invalidPayments as $payment) {
            if ($payment->payment_proof && Storage::disk('public')->exists($payment->payment_proof)) {
                Storage::disk('public')->delete($payment->payment_proof);
            }
            if ($payment->order && $payment->order->status === 'pending') {
                $payment->order->update(['status' => 'cancelled']);
            }
            $payment->delete();
            $totalDeleted++;
        }

        return back()->with('success', "{$totalDeleted} data bukti transfer tidak valid/kadaluwarsa telah dihapus.");
    }
}