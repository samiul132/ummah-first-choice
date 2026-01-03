<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'order_number', 
        'full_name', 'email', 
        'mobile', 
        'address', 
        'payment_method', 
        'subtotal', 
        'shipping', 
        'total', 
        'due_amount',
        'paid_amount',  
        'status', 
        'payment_status', 
        'transaction_id', 
        'notes'
    ];

     protected $casts = [
        'subtotal'   => 'decimal:2',
        'shipping'   => 'decimal:2',
        'total'      => 'decimal:2',
        'due_amount' => 'decimal:2',  
    ];

    /*public function items()
    {
        return $this->hasMany(OrderItem::class);
    }*/

    public function getPhoneAttribute()
    {
        return $this->mobile;
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\UserAccount::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(\App\Models\OrderItem::class, 'order_id');
    }


}
