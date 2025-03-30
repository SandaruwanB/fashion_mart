<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesLines extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'unit_price',
        'total_price',
    ];

    public function sale(){
        return $this->belongsTo(Sales::class, 'order_id');
    }

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
}
