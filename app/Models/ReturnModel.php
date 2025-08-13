<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnModel extends Model
{
    use HasFactory;

    protected $table = 'return_models'; // table name explicitly define karo

    protected $fillable = [
        'product_id',
        'platform_id',
        'quantity',
        'status',
    ];

    // Relations (optional)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }
}
