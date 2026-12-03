<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CakeDesign extends Model
{
    protected $fillable = [
        'user_id',
        'usuario_nombre',
        'titulo',
        'tematica',
        'forma',
        'pisos',
        'tamano',
        'sabor',
        'relleno',
        'especificaciones',
        'guide_prompt',
        'dedicatoria',
        'precio',
        'reutilizaciones_count',
        'premio_otorgado',
        'image_url',
        'compartida_comunidad',
    ];

    protected $casts = [
        'pisos' => 'integer',
        'precio' => 'decimal:2',
        'reutilizaciones_count' => 'integer',
        'premio_otorgado' => 'boolean',
        'compartida_comunidad' => 'boolean',
    ];
}