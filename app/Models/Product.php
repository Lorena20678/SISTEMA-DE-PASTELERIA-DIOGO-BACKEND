<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'precio' => 'float',
        'precioActual' => 'float',
        'is_active' => 'boolean',
    ];
}