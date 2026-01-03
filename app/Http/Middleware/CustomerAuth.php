<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if the user is authenticated using the 'customer_auth' guard
        if (!Auth::guard('customer_auth')->check()) {
            // If not authenticated, redirect to the login page (you can change this route)
            return redirect()->route('home');
        }

        // If authenticated, proceed with the request
        return $next($request);
    }
}
