<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionQuota extends Model
{
    protected $fillable = ['shop_id', 'date', 'max_quota', 'used_quota', 'is_closed'];

    protected $casts = [
        'is_closed' => 'boolean',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
