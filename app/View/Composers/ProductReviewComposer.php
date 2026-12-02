<?php

namespace App\View\Composers;

use App\Models\ProductReview;
use Illuminate\View\View;

class ProductReviewComposer
{
    public function compose(View $view): void
    {
        $product = $view->getData()['product'];

        $view->with([
            'summary' => ProductReview::summaryFor($product->id),
            'reviews' => ProductReview::with('user')
                ->where('product_id', $product->id)
                ->latest()
                ->get(),
            'ownReview' => auth()->check()
                ? ProductReview::where('product_id', $product->id)->where('user_id', auth()->id())->first()
                : null,
        ]);
    }
}
