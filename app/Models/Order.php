<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'delivery_address',
        'delivery_date',
        'subtotal',
        'delivery_fee',
        'total_price',
        'payment_method',
        'status',
        'ai_generation_id',
        // --- AGREGA ESTOS CAMPOS QUE ENVÍA EL FRONTEND ---
        'latitude',
        'longitude',
        'is_custom_order',
        'scheduled_date',
        'scheduled_time',
        'payment_details'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}