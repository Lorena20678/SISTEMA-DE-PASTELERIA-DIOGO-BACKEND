<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomizationOption extends Model
{
    protected $fillable = [
        'category',
        'name',
        'extra_price',
    ];

    protected $casts = [
        'extra_price' => 'decimal:2',
    ];
}