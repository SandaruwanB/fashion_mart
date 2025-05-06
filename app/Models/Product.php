<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
    * The attributes that are mass assignable.
    *
    * @var list<string>
    */
    protected $fillable = [
        'name',
        'sub_name',
        'description',
        'available_qty',
        'sold_qty',
        'rating',
        'colors',
        'images',
        'price',
        'categ_id',
        'seller_id'
    ];

    protected $casts = [
        'images' => 'array',
        'colors' => 'array'
    ];

    public function category(){
        return $this->belongsTo(ProductCateg::class, 'categ_id');
    }

    public function saleLine(){
        return $this->hasMany(SalesLines::class, 'product_id');
    }

    public function seller(){
        return $this->belongsTo(User::class, 'seller_id');
    }
}
