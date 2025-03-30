<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'code',
        'status',
        'buyer_id',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function salesLines(){
        return $this->hasMany(SalesLines::class, 'order_id');
    }
}
