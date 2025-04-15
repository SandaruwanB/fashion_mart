<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardSlide extends Model
{
    protected $fillable = [
        'image',
        'heading',
        'sub_title',
        'is_active',
    ];
}
