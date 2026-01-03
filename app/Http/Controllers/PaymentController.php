<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Libraries\SSLCommerz\SslCommerzNotification;
use App\Models\Order;
use App\Models\TempOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * SSLCommerz payment initialization
     */
    public function sslPayment(Request $request)
    {
        $tempOrderId = $request->temp_order_id;
        $amount = $request->amount;

        // Get temp order from database
        $tempOrder = TempOrder::findOrFail($tempOrderId);

        if (empty($tempOrder->mobile)) {
            return back()->with('error', '⚠️ গ্রাহক ফোন নম্বর অনুপস্থিত!');
        }

        $post_data = [
            'total_amount'   => $amount,
            'currency'       => 'BDT',
            'tran_id'        => $tempOrder->order_number,

            'cus_name'       => $tempOrder->full_name ?? 'Customer',
            'cus_email'      => $tempOrder->email ?? 'noemail@example.com',
            'cus_add1'       => $tempOrder->address ?? 'Dhaka',
            'cus_add2'       => '',
            'cus_city'       => 'Dhaka',
            'cus_state'      => 'Dhaka',
            'cus_postcode'   => '1000',
            'cus_country'    => 'Bangladesh',
            'cus_phone'      => (string) $tempOrder->mobile,
            'cus_fax'        => '',

            'ship_name'      => 'Store',
            'ship_add1'      => 'Dhaka',
            'ship_add2'      => '',
            'ship_city'      => 'Dhaka',
            'ship_state'     => 'Dhaka',
            'ship_postcode'  => '1000',
            'ship_country'   => 'Bangladesh',

            'product_category' => 'order',
            'product_name'     => $tempOrder->is_cod ? 'ডেলিভারি চার্জ (COD)' : 'সম্পূর্ণ অর্ডার পেমেন্ট',
            'shipping_method'  => 'Courier',
            'product_profile'  => 'general',
            'num_of_item'      => 1,
        ];

        // ✅ Store temp order ID & user info in session - payment gateway থেকে return করে আসতে
        Session::put('temp_order_id', $tempOrderId);
        Session::put('user_id_backup', auth('frontend')->id() ?? auth('web')->id());

        Log::info('🚀 SSLCommerz Payment Initiated', [
            'temp_order_id' => $tempOrderId,
            'order_number' => $tempOrder->order_number,
            'user_id' => $tempOrder->user_id,
            'amount' => $amount,
            'is_cod' => $tempOrder->is_cod,
        ]);

        $sslc = new SslCommerzNotification();
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (!is_array($payment_options)) {
            return response($payment_options);
        }

        if (isset($payment_options['GatewayPageURL'])) {
            return redirect($payment_options['GatewayPageURL']);
        }

        return back()->with('error', 'পেমেন্ট শুরু করা যায়নি।');
    }

    /**
     * ✅ Payment success handler - Re-authenticate user if needed
     */
    public function success(Request $request)
    {
        Log::info('✅ SSLCommerz Payment Success Callback', [
            'tran_id' => $request->input('tran_id'),
            'status' => $request->input('status'),
            'session_user' => Auth::guard('frontend')->id(),
        ]);

        $tran_id = $request->input('tran_id');
        $status = $request->input('status');

        if ($status != 'VALID') {
            Log::error('❌ Invalid payment status', ['status' => $status]);
            return redirect()->route('home')->with('error', '❌ পেমেন্ট যাচাইকরণ ব্যর্থ!');
        }

        // Get temp order from database (NOT from session)
        $tempOrder = TempOrder::where('order_number', $tran_id)->first();

        if (!$tempOrder) {
            Log::error('❌ Temp order not found', ['tran_id' => $tran_id]);
            return redirect()->route('home')->with('error', '❌ অর্ডার খুঁজে পাওয়া যায়নি!');
        }

        // ✅ যদি session expire হয়েছে, তাহলে user re-authenticate করুন
        if (!Auth::guard('frontend')->check() && $tempOrder->user_id) {
            $user = \App\Models\UserAccount::find($tempOrder->user_id);
            if ($user) {
                Auth::guard('frontend')->loginUsingId($user->id, true);
                Log::info('✅ User re-authenticated after payment', ['user_id' => $user->id]);
            }
        }

        $cart = json_decode($tempOrder->cart_items, true);

        Log::info('💳 Creating order in main table', [
            'order_number' => $tran_id,
            'user_id' => $tempOrder->user_id,
            'is_cod' => $tempOrder->is_cod,
            'total' => $tempOrder->total,
        ]);

        // ✅ Create order in main orders table with user_id from temp order
        $order = Order::create([
            'user_id'        => $tempOrder->user_id, // ✅ সরাসরি temp order থেকে
            'order_number'   => $tempOrder->order_number,
            'full_name'      => $tempOrder->full_name,
            'email'          => $tempOrder->email,
            'mobile'         => $tempOrder->mobile,
            'address'        => $tempOrder->address,
            'payment_method' => $tempOrder->payment_method,
            'subtotal'       => (float) $tempOrder->subtotal,
            'shipping'       => (float) $tempOrder->shipping,
            'total'          => (float) $tempOrder->total,
            'paid_amount'    => (float) $tempOrder->paid_amount,
            'due_amount'     => (float) $tempOrder->due_amount,
            'transaction_id' => $request->input('bank_tran_id'),
            'status'         => $tempOrder->is_cod ? 'Processing' : 'Confirmed',
            'payment_status' => $tempOrder->is_cod ? 'Partially Paid' : 'Completed',
        ]);

        // Save order items
        foreach ($cart as $item) {
            $order->items()->create([
                'product_id'   => $item['product_id'],
                'product_name' => $item['name'],
                'quantity'     => $item['quantity'],
                'price'        => $item['price'],
                'color'        => $item['color'] ?? null,
                'size'         => $item['size'] ?? null,
                'subtotal'     => $item['price'] * $item['quantity'],
            ]);
        }

        // ✅ Update product variant stock if order is confirmed
        if ($order->status === 'Confirmed') {
            foreach ($order->items as $item) {
                $variant = \App\Models\ProductVariant::where('product_id', $item->product_id)
                    ->where(function($query) use ($item) {
                        $query->whereRaw('FIND_IN_SET(?, REPLACE(color, " ", ""))', [strtolower($item->color)])
                              ->orWhereRaw('FIND_IN_SET(?, REPLACE(size, " ", ""))', [strtolower($item->size)]);
                    })
                    ->first();


                if ($variant) {
                    // Reduce stock based on ordered quantity
                    $variant->stock = max(0, $variant->stock - $item->quantity);
                    $variant->save();
                }
            }

            \Log::info('🧾 Product stock updated successfully after confirmed order', [
                'order_id' => $order->id,
            ]);
        }

        // Delete temp order after successful payment
        $tempOrder->delete();

        // ✅ Clear all sessions
        Session::forget(['cart', 'buy_now_product', 'temp_order_id', 'user_id_backup']);

        // Success message
        if ($tempOrder->is_cod) {
            $message = sprintf(
                '✅ ডেলিভারি চার্জ ৳%s পরিশোধ হয়েছে! বাকি ৳%s ডেলিভারির সময় দিন।',
                number_format($tempOrder->paid_amount, 2),
                number_format($tempOrder->due_amount, 2)
            );
        } else {
            $message = sprintf(
                '✅ পেমেন্ট সফল হয়েছে! মোট ৳%s পরিশোধ সম্পন্ন।',
                number_format($tempOrder->total, 2)
            );
        }

        Log::info('✅ Order created successfully', [
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'is_authenticated' => Auth::guard('frontend')->check(),
        ]);

        return redirect()->route('home')->with('success', $message);
    }

    /**
     * Payment failure - Delete temp order
     */
    public function fail(Request $request)
    {
        Log::info('❌ SSLCommerz Payment Failed', [
            'tran_id' => $request->input('tran_id'),
        ]);

        $tran_id = $request->input('tran_id');

        // Delete temp order if payment failed
        TempOrder::where('order_number', $tran_id)->delete();

        Session::forget(['cart', 'buy_now_product', 'temp_order_id', 'user_id_backup']);

        return redirect()->route('checkout')->with('error', '❌ পেমেন্ট ব্যর্থ হয়েছে! আবার চেষ্টা করুন।');
    }

    /**
     * Payment cancelled - Delete temp order
     */
    public function cancel(Request $request)
    {
        Log::info('⚠️ SSLCommerz Payment Cancelled', [
            'tran_id' => $request->input('tran_id'),
        ]);

        $tran_id = $request->input('tran_id');

        // Delete temp order if payment cancelled
        TempOrder::where('order_number', $tran_id)->delete();

        Session::forget(['cart', 'buy_now_product', 'temp_order_id', 'user_id_backup']);

        return redirect()->route('checkout')->with('error', '⚠️ পেমেন্ট বাতিল করা হয়েছে!');
    }

    /**
     * IPN callback
     */
    public function ipn(Request $request)
    {
        Log::info('📦 SSLCommerz IPN Callback', [
            'tran_id' => $request->input('tran_id'),
            'status' => $request->input('status'),
        ]);

        $tran_id = $request->input('tran_id');
        $status  = $request->input('status');

        if ($status === 'VALID') {
            $order = Order::where('order_number', $tran_id)->first();
            
            if ($order) {
                $order->update(['payment_status' => 'Confirmed']);
            }
        }

        return response()->json(['message' => 'IPN processed']);
    }
}