<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\TempOrder;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function buyNow(Request $request)
    {
        Session::forget('buy_now_product');

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'color'      => 'required|string',
            'size'       => 'required|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        $checkoutItem = [
            'product_id' => $product->id,
            'name'       => $product->name,
            'price'      => $product->discount_price ?? $product->price,
            'quantity'   => $request->quantity,
            'image'      => $product->main_image,
            'color'      => $request->color,
            'size'       => $request->size,
        ];

        Session::put('buy_now_product', $checkoutItem);
        
        return redirect()->route('checkout');
    }

    public function index(Request $request)
    {
        $cart = [];
        $isBuyNow = false;

        if ($request->query('source') === 'cart') {
            Session::forget('buy_now_product');
        }

        if (Session::has('buy_now_product')) {
            $cart = [Session::get('buy_now_product')];
            $isBuyNow = true;
        } else {
            $cart = Session::get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'কোনো পণ্য নির্বাচিত নেই!');
        }

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $shipping = 70;
        $total = $subtotal + $shipping;

        return view('frontend.checkout', compact('cart', 'subtotal', 'shipping', 'total', 'isBuyNow'));
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string',
            'email'     => 'required|email',
            'mobile'    => 'required|string',
            'address'   => 'required|string',
            'shipping'  => 'nullable|numeric',
            'payment'   => 'required|string',
        ]);

        $userId = null;
        if (Auth::guard('frontend')->check()) {
            $userId = Auth::guard('frontend')->id();
        } elseif (Auth::guard('web')->check()) {
            $userId = Auth::guard('web')->id();
        }

        Log::info('📝 Order Placement Attempt', [
            'frontend_user' => Auth::guard('frontend')->check(),
            'web_user' => Auth::guard('web')->check(),
            'user_id' => $userId,
        ]);

        $cart = [];
        if (Session::has('buy_now_product')) {
            $cart = [Session::get('buy_now_product')];
        } else {
            $cart = Session::get('cart', []);
        }

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'আপনার কার্ট খালি!');
        }

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $shipping = $request->shipping ?? 70.00;
        $total = $subtotal + $shipping;
        
        $isCOD = ($request->payment === 'cod');

        if ($isCOD) {
            $paidAmount    = $shipping;
            $dueAmount     = $subtotal;
        } else {
            $paidAmount    = $total;
            $dueAmount     = 0.00;
        }

        $orderNumber = uniqid('ORD-');

        $tempOrder = TempOrder::create([
            'order_number'   => $orderNumber,
            'user_id'        => $userId, 
            'full_name'      => $request->full_name,
            'email'          => $request->email,
            'mobile'         => $request->mobile,
            'address'        => $request->address,
            'payment_method' => $request->payment,
            'subtotal'       => (float) $subtotal,
            'shipping'       => (float) $shipping,
            'total'          => (float) $total,
            'paid_amount'    => (float) $paidAmount,
            'due_amount'     => (float) $dueAmount,
            'is_cod'         => (bool) $isCOD,
            'cart_items'     => json_encode($cart),
        ]);

        Log::info('💾 Temp order created', [
            'temp_order_id'  => $tempOrder->id,
            'order_number'   => $orderNumber,
            'user_id'        => $userId,
            'subtotal'       => $subtotal,
            'total'          => $total,
            'is_cod'         => $isCOD,
        ]);

        return redirect()->route('payment.ssl', [
            'temp_order_id' => $tempOrder->id,
            'amount'        => $paidAmount,
        ]);
    }
}