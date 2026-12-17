<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'shop_id',
        'name',
        'category',
        'colors',
        'price',
        'discount_percent',
        'stock',
        'image',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}