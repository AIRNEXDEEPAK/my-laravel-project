<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{



   protected $fillable = ['product_id', 'platform_id', 'quantity', 'status'];

    protected $attributes = [
        'status' => 'fulfilled',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }
}



