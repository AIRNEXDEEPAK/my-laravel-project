<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accept extends Model
{
    use HasFactory;

  
    protected $table = 'accepts';

    protected $fillable = [
    'return_models_id',
    'barcode',
    'accepted_date',
    'product_id',
    'platform_id',
    'status',
    'rto', 
];
  
    public function returnModel()
    {
        return $this->belongsTo(ReturnModel::class, 'return_models_id');
    }
}
