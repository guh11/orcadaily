<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_name',
        'name',
        'description',
        'price',
        'stock',
        'weight_gram',
        'image',
        'is_active',
    ];

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class, 'product_id');
    }

    public function activePromotion(int $qty = 1): ?Promotion
    {
        return $this->promotions()
            ->running()
            ->get()
            ->filter(fn (Promotion $promo) => $promo->remaining_stock >= $qty)
            ->sortBy('promo_price')
            ->first();
    }
}