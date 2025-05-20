<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesLines extends Model
{
    protected $fillable = [
        'buyer_id',
        'product_id',
        'qty',
        'unit_price',
        'total_price',
        'status',
        'payment_status',
        'payment_method',
    ];

    public function buyer(){
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
}
