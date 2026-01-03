<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Slider;
use App\Models\SpecialOffer;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(){
        $data['slider'] = Slider::get();
        $data['special_offer'] = SpecialOffer::where('status', 'active')->get();
        $data['special_offer_latest'] = SpecialOffer::where('status', 'active')
            ->latest()
            ->take(2)
            ->get();
        $data['categories'] = Category::get(); 
        $data['products'] = Product::with('variants')->get(); 
        $data['recent_products'] = Product::with('variants')->latest()->take(8)->get(); 
        return view('frontend.home', $data);
    }

}
