<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = ['shop_id', 'title', 'category', 'image', 'description'];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
