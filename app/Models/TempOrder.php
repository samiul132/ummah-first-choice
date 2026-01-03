<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempOrder extends Model
{
    use HasFactory;

    protected $table = 'temp_orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'full_name',
        'email',
        'mobile',
        'address',
        'payment_method',
        'subtotal',
        'shipping',
        'total',
        'paid_amount',
        'due_amount',
        'is_cod',
        'cart_items',
    ];

    protected $casts = [
        'subtotal'   => 'float',
        'shipping'   => 'float',
        'total'      => 'float',
        'paid_amount' => 'float',
        'due_amount' => 'float',
        'is_cod'     => 'boolean',
    ];
}