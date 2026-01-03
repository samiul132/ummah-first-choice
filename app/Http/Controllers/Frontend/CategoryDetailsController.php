<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryDetailsController extends Controller
{
    public function categoryDetails($slug)
    {
        $data['category'] = Category::where('slug', $slug)->firstOrFail();
        $data['products'] = Product::where('category_id', $category->id)->get();

        return view('frontend.category-details', $data);
    }

}
