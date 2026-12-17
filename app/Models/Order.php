<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'shop_id',
        'material_id',
        'print_type_id',
        'customer_name',
        'customer_whatsapp',
        'quantity',
        'total_price',
        'dp_amount',
        'production_date',
        'design_notes',
        'design_file',
        'dp_status',
        'production_stage',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function printType()
    {
        return $this->belongsTo(PrintType::class);
    }
}
