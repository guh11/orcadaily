<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    public const TYPES = [
        'flash_sale' => 'Flash Sale',
        'deal_of_the_day' => 'Deal of the Day',
        'special_promo' => 'Promo Spesial',
    ];

    protected $fillable = [
        'product_id', 'title', 'type', 'discount_type', 'discount_value',
        'flash_stock', 'sold_count', 'start_date', 'end_date', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class, 'product_id', 'product_id');
    }

    public function scopeRunning($query)
    {
        return $query->where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function getStatusAttribute(): string
    {
        return match (true) {
            ! $this->is_active => 'Nonaktif',
            $this->start_date->isFuture() => 'Terjadwal',
            $this->end_date->isPast() => 'Berakhir',
            default => 'Berjalan',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getOriginalPriceAttribute(): float
    {
        return (float) $this->product->price;
    }

    public function getPromoPriceAttribute(): float
    {
        $price = $this->original_price;

        $discounted = $this->discount_type === 'percentage'
            ? $price - ($price * $this->discount_value / 100)
            : $price - $this->discount_value;

        return max(round($discounted), 0);
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->original_price <= 0) {
            return 0;
        }

        return (int) round((1 - $this->promo_price / $this->original_price) * 100);
    }

    public function getRemainingStockAttribute(): int
    {
        if ($this->flash_stock === null) {
            return (int) $this->product->stock;
        }

        return max($this->flash_stock - $this->sold_count, 0);
    }

    public function getSoldPercentAttribute(): int
    {
        if (! $this->flash_stock) {
            return 0;
        }

        return (int) min(round($this->sold_count / $this->flash_stock * 100), 100);
    }
}
