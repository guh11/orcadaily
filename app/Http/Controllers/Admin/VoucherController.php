<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VoucherRequest;
use App\Models\Voucher;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->paginate(10);

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create', [
            'voucher' => new Voucher(['discount_type' => 'percentage', 'min_purchase' => 0, 'is_active' => true]),
        ]);
    }

    public function store(VoucherRequest $request)
    {
        Voucher::create($this->payload($request));

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dibuat.');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    public function update(VoucherRequest $request, Voucher $voucher)
    {
        $voucher->update($this->payload($request));

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dihapus.');
    }

    private function payload(VoucherRequest $request): array
    {
        $data = $request->validated();
        $data['min_purchase'] = $data['min_purchase'] ?? 0;

        return $data;
    }
}
