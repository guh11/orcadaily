<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Products;
use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::with('product')->latest()->paginate(10);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create', [
            'promotion' => new Promotion(['type' => 'flash_sale', 'discount_type' => 'percentage', 'is_active' => true]),
            'products' => $this->products(),
        ]);
    }

    public function store(PromotionRequest $request)
    {
        Promotion::create($this->payload($request));

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.edit', [
            'promotion' => $promotion,
            'products' => $this->products(),
        ]);
    }

    public function update(PromotionRequest $request, Promotion $promotion)
    {
        $promotion->update($this->payload($request));

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil dihapus.');
    }

    private function products()
    {
        return Products::orderBy('name')->get(['id', 'name', 'price', 'stock']);
    }

    private function payload(PromotionRequest $request): array
    {
        $data = $request->validated();

        if ($data['type'] !== 'flash_sale') {
            $data['flash_stock'] = null;
        }

        return $data;
    }
}
