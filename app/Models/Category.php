<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name'];   // kolom yang boleh diisi lewat kode

    public function products(): HasMany
    {
        return $this->hasMany(Products::class, 'category_name', 'name');
    }
}
