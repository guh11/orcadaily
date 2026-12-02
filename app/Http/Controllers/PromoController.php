<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\Voucher;

class PromoController extends Controller
{
    public function index()
    {
        $withRating = fn ($query) => $query->with('product')->withAvg('reviews', 'rating')->withCount('reviews');

        $deals = $withRating(Promotion::running()->ofType('deal_of_the_day'))
            ->orderBy('end_date')
            ->take(2)
            ->get();

        $specials = $withRating(Promotion::running()->ofType('special_promo'))
            ->orderBy('end_date')
            ->take(6)
            ->get();

        $vouchers = Voucher::available()->orderBy('valid_until')->get();

        return view('promo.index', compact('deals', 'specials', 'vouchers'));
    }
}
