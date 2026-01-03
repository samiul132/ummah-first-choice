<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopDetailsController extends Controller
{
    public function shopDetails(){

        return view('frontend.shop-details');
    }
}
