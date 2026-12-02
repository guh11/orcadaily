<?php

namespace App\Providers;

use App\View\Composers\FlashSaleComposer;
use App\View\Composers\ProductReviewComposer;
use App\View\Composers\TestimonialComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.flash-sale-exclusive', FlashSaleComposer::class);
        View::composer('partials.testimonials', TestimonialComposer::class);
        View::composer('partials.product-reviews', ProductReviewComposer::class);
    }
}
