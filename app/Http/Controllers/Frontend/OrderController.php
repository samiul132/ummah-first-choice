<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Show logged-in user's orders
     */
    public function index()
    {
        if (!Auth::guard('frontend')->check()) {
            return redirect()->route('order.history');
        }

        $data['orders'] = Order::where('user_id', auth('frontend')->id())
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.orders.index', $data);
    }

    /**
     * Track Order Page (Phone/Email দিয়ে খুঁজবে)
     */
    public function trackOrder()
    {
        return view('frontend.track_order');
    }

    /**
     * Search Order by Phone or Email
     */
    public function searchOrder(Request $request)
    {
        $request->validate([
            'search' => 'required|string|min:5',
        ], [
            'search.required' => 'ফোন নম্বর বা ইমেইল লিখুন',
            'search.min' => 'কমপক্ষে ৫ অক্ষর লিখুন',
        ]);

        $search = trim($request->search);

        $data['search'] = $search;

        $orders = Order::with('items')
            ->where(function($query) use ($search) {
                $query->where('mobile', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            return back()->with('error', '❌ কোনো অর্ডার পাওয়া যায়নি! সঠিক ফোন নম্বর বা ইমেইল দিয়ে চেষ্টা করুন।');
        }

        $data['orders'] = $orders;

        return view('frontend.track_order_result', $data);
    }


    /**
     * Show single order details
     */
    public function show($orderId)
    {
        $data['order'] = Order::with('items')->findOrFail($orderId);

        // Check access permission
        if ($order->user_id && Auth::guard('frontend')->check()) {
            if ($order->user_id !== auth('frontend')->id()) {
                return redirect()->route('home')->with('error', '❌ Access denied');
            }
        }

        return view('frontend.order_details', $data);
    }
}