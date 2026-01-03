<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
     public function add(Request $request)
    {
        $user = Auth::guard('frontend')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Please login first']);
        }

        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Already in wishlist']);
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
        ]);

        $count = Wishlist::where('user_id', $user->id)->count();

        return response()->json(['success' => true, 'count' => $count]);
    }

    public function getWishlist()
    {
        $user = Auth::guard('frontend')->user();
        if (!$user) {
            return response()->json([]);
        }

        $wishlist = Wishlist::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($wishlist);
    }

    public function remove($id)
    {
        $user = Auth::guard('frontend')->user();
        Wishlist::where('user_id', $user->id)
            ->where('product_id', $id)
            ->delete();

        $count = Wishlist::where('user_id', $user->id)->count();

        return response()->json(['success' => true, 'count' => $count]);
    }
}


