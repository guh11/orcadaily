<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Products extends Model 
{ 
    // Nama tabel yang diwakili Model ini 
    protected $table = 'products'; 
 
    // Kolom yang boleh diisi lewat kode 
    protected $fillable = ['category_name', 'name', 'description', 'price', 'stock', 'weight_gram', 'image']; 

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

        return asset('asset/img/lOGO ORCA DAILY.jpg');
    }
} 