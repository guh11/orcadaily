<?php

namespace App\View\Composers;

use App\Models\ProductReview;
use Illuminate\View\View;

class TestimonialComposer
{
    public function compose(View $view): void
    {
        $view->with('testimonials', ProductReview::featured()
            ->with(['user', 'product'])
            ->latest()
            ->take(3)
            ->get());
    }
}
