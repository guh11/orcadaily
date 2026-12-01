<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('q');

        $reviews = ProductReview::with(['product', 'user'])
            ->when($request->filled('rating'), fn ($query) => $query->where('rating', $request->integer('rating')))
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('comment', 'like', "%{$keyword}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$keyword}%"))
                        ->orWhereHas('product', fn ($product) => $product->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'keyword'));
    }

    public function toggleFeatured(ProductReview $review)
    {
        $review->update(['is_featured' => ! $review->is_featured]);

        return back()->with('success', $review->is_featured
            ? 'Ulasan disematkan ke halaman beranda.'
            : 'Ulasan dilepas dari halaman beranda.');
    }

    public function destroy(ProductReview $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
