<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerRequest extends Model
{
    protected $fillable = [
        'nic',
        'contact',
        'address',
        'status',
        'buyer_id'
    ];

    public function buyer(){
        return $this->belongsTo(User::class, 'buyer_id');
    }
}
