<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 'slug', 'description', 'short_description', 'price', 'discount_price',
        'stock', 'sku', 'size', 'color', 'material', 'gender',
        'category_id', 'brand_id', 'tags', 'weight', 'dimensions',
        'status', 'featured', 'rating', 
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    public function brand()
    {
        return $this->belongsTo(\App\Models\Brand::class, 'brand_id');
    }
    
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
    
    public function getTotalStockAttribute()
    {
        return $this->variants()->sum('stock');
    }
    
    public function hasStock($quantity = 1)
    {
        return $this->getTotalStockAttribute() >= $quantity;
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->price > 0 && $this->discount_price && $this->discount_price < $this->price) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }
}