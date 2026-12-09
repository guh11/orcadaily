<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Products extends Model
{
    protected $table = 'products';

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

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class, 'product_id');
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

    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image) && $this->image !== 'img') {
            $cleanPath = ltrim($this->image, '/');

            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }

            if (file_exists(public_path('storage/' . $cleanPath))) {
                return asset('storage/' . $cleanPath);
            }

            return asset('storage/' . $cleanPath);
        }

        if (file_exists(public_path('asset/img/POSTER.jpg'))) {
            return asset('asset/img/POSTER.jpg');
        }

        return asset('asset/img/LOGO ORCA DAILY.jpg');
    }

    public function getImageFocusClassAttribute(): string
    {
        $raw = strtolower((string) $this->image);

        if (str_contains($raw, 'sambal bawang')) {
            return 'orca-product-img--sambal-bawang';
        }

        if (str_contains($raw, 'sambal terasi')) {
            return 'orca-product-img--sambal-terasi';
        }

        return '';
    }
} 