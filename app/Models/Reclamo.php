<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamo extends Model
{
    use HasFactory;

    protected $table = 'reclamos';

    protected $fillable = [
        'codigo_reclamo',
        'tipo_doc',
        'numero_doc',
        'nombres',
        'apellidos',
        'email',
        'telefono',
        'direccion',
        'departamento',
        'provincia',
        'distrito',
        'tipo_bien',
        'monto_reclamado',
        'descripcion_bien',
        'tipo_reclamo',
        'detalle_reclamo',
        'pedido_cliente',
        'estado',
    ];

    protected $casts = [
        'monto_reclamado' => 'decimal:2',
    ];
}