<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'size', 'color', 'dimensions', 'stock', 'price', 'sku'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    protected $table = 'product_variants';
    protected $guarded = [];
}