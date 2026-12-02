<?php

namespace App\View\Composers;

use App\Models\Promotion;
use Illuminate\View\View;

class FlashSaleComposer
{
    public function compose(View $view): void
    {
        $flashSales = Promotion::running()
            ->ofType('flash_sale')
            ->with('product')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderBy('end_date')
            ->get()
            ->filter(fn (Promotion $promotion) => $promotion->product && $promotion->remaining_stock > 0)
            ->values();

        $view->with([
            'featuredSale' => $flashSales->first(),
            'otherSales' => $flashSales->slice(1, 3)->values(),
        ]);
    }
}
