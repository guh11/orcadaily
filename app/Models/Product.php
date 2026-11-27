<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}