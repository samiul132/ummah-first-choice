<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BkashController extends Controller
{
    // Token নেওয়ার একটা helper method (এখানে sandbox demo হিসেবে দেখাচ্ছি)
    private function getBkashToken()
    {
        $response = Http::withHeaders([
            'username' => env('BKASH_USERNAME'),
            'password' => env('BKASH_PASSWORD')
        ])->post('https://checkout.sandbox.bka.sh/v1.2.0-beta/checkout/token/grant', [
            'app_key' => env('BKASH_APP_KEY'),
            'app_secret' => env('BKASH_APP_SECRET')
        ]);

        return $response['id_token'] ?? null;
    }

    // 👉 তোমার payment create method
    public function bkashPayment(Request $request)
    {
        $amount = $request->amount;

        $token = $this->getBkashToken();
        if (!$token) {
            return back()->with('error', 'Bkash token failed');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'X-APP-Key' => env('BKASH_APP_KEY'),
            'Content-Type' => 'application/json'
        ])->post('https://checkout.sandbox.bka.sh/v1.2.0-beta/payment/create', [
            'amount' => $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => uniqid(),
        ]);

        if (isset($response['bkashURL'])) {
            return redirect($response['bkashURL']);
        } else {
            return back()->with('error', 'Bkash payment initialization failed.');
        }
    }
}
