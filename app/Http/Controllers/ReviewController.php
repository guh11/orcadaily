<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\ProductReview;
use App\Models\Products;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Products $product)
    {
        $review = ProductReview::firstOrNew([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
        ]);

        $isNew = ! $review->exists;

        $review->fill($request->validated());

        // Ulasan yang diubah harus dimoderasi ulang sebelum tampil di beranda.
        if ($review->isDirty(['rating', 'comment'])) {
            $review->is_featured = false;
        }

        $review->save();

        return redirect()
            ->to(route('products.show', $product->id) . '#ulasan')
            ->with('review_success', $isNew ? 'Terima kasih, ulasanmu sudah dikirim.' : 'Ulasanmu berhasil diperbarui.');
    }
}
