<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'description', 'discount_type', 'discount_value', 'min_purchase',
        'max_discount', 'quota', 'used_count', 'valid_until', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'min_purchase' => 'float',
            'max_discount' => 'float',
            'valid_until' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function setCodeAttribute(string $value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->where('valid_until', '>=', now())
            ->whereColumn('used_count', '<', 'quota');
    }

    public function getStatusAttribute(): string
    {
        return match (true) {
            ! $this->is_active => 'Nonaktif',
            $this->valid_until->isPast() => 'Kedaluwarsa',
            $this->remaining_quota === 0 => 'Habis',
            default => 'Aktif',
        };
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max($this->quota - $this->used_count, 0);
    }

    public function getLabelAttribute(): string
    {
        return $this->discount_type === 'percentage'
            ? 'DISKON ' . rtrim(rtrim(number_format($this->discount_value, 2, ',', '.'), '0'), ',') . '%'
            : 'POTONGAN Rp ' . number_format($this->discount_value, 0, ',', '.');
    }

    public function discountFor(float $subtotal): float
    {
        if ($subtotal < $this->min_purchase) {
            return 0;
        }

        $discount = $this->discount_type === 'percentage'
            ? $subtotal * $this->discount_value / 100
            : $this->discount_value;

        if ($this->max_discount !== null) {
            $discount = min($discount, $this->max_discount);
        }

        return min(round($discount), $subtotal);
    }
}
