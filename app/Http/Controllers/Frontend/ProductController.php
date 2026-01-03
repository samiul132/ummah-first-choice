<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function product_details($slug)
    {
        $product = Product::with('variants')->where('slug', $slug)->firstOrFail(); 
        $otherProducts = Product::with('variants')
                                ->where('id', '!=', $product->id)
                                ->latest()
                                ->take(8)
                                ->get();
        return view('frontend.product-details', compact('product', 'otherProducts'));
    }
    
    public function getVariants($productId)
    {
        $product = Product::with('variants')->findOrFail($productId);
        return response()->json([
            'variants' => $product->variants
        ]);
    }


}
