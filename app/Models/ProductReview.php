<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    protected $fillable = ['product_id', 'user_id', 'rating', 'comment', 'is_featured'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getInitialsAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->user->name ?? '')))
            ->filter()
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: '?';
    }

    public static function summaryFor(int $productId): array
    {
        $counts = static::where('product_id', $productId)
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $total = (int) $counts->sum();
        $sum = $counts->reduce(fn ($carry, $count, $rating) => $carry + $rating * $count, 0);

        return [
            'total' => $total,
            'average' => $total ? round($sum / $total, 1) : 0,
            'distribution' => collect(range(5, 1))
                ->mapWithKeys(fn ($star) => [$star => (int) ($counts[$star] ?? 0)])
                ->all(),
        ];
    }
}
