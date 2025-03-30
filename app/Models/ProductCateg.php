<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCateg extends Model
{
    protected $fillable = [
        'name',
        'type',
        'image'
    ];

    public function products(){
        return $this->hasMany(Product::class, 'categ_id');
    }
}
