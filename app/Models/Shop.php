<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Shop extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'city',
        'whatsapp',
        'description',
        'default_daily_quota',
        'discount_percent',
        'status',
        'fast_track_status',
        'partner_tier',
        'partner_expires_at',
        'product_partner_tier',
        'product_partner_expires_at',
    ];

    public function getStagesListAttribute(): array
    {
        $path = "shop_stages/shop_{$this->id}.json";

        if (Storage::disk('local')->exists($path)) {
            $stages = json_decode(Storage::disk('local')->get($path), true);
            if (is_array($stages) && count($stages) > 0) {
                return array_values($stages);
            }
        }

        return [
            'Antrean Produksi',
            'Setting Film',
            'Proses Sablon',
            'Finishing & QC',
            'Selesai',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function printTypes()
    {
        return $this->hasMany(PrintType::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function productionQuotas()
    {
        return $this->hasMany(ProductionQuota::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}