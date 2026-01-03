<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class ProfileController extends Controller
{

    public function index()
    {
        $user = Auth::guard('frontend')->user();
        $data['user'] = $user;
        $data['orders'] = Order::where('user_id', $user->id)->get();
        return view('frontend.profile', $data);
    }

}

