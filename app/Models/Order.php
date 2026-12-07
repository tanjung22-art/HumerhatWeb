<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'customer_name',
        'customer_email',
        'shipping_address',
        'currency',
        'subtotal_idr',
        'subtotal_usd',
        'items',
        'payment_method',
        'payment_channel',
        'payment_account',
        'sender_name',
        'payment_reference',
        'paid_at',
        'payment_expires_at',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal_idr' => 'integer',
        'subtotal_usd' => 'float',
        'paid_at' => 'datetime',
        'payment_expires_at' => 'datetime',
    ];
}