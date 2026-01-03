<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /*public function categoryDetails($slug)
    {
        $data['category'] = Category::where('slug', $slug)->firstOrFail();
        $data['products'] = Product::where('category_id', $category->id)->get();

        return view('frontend.category-details', $data);
    }*/
    public function categoryDetails($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $products = Product::with('variants')
                          ->where('category_id', $category->id)
                          ->where('status', 'active')
                          ->get();
        
        return view('frontend.category-details', compact('category', 'products'));
    }
}
