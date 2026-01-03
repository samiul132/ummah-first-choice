<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\UserAccount;

class AuthController extends Controller
{
    /**
     * Handle frontend user registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_account,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Create new frontend user
        $user = UserAccount::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Auto login after registration
        Auth::guard('frontend')->login($user);

        return redirect()->route('home')->with('success', 'Account created successfully!');
    }

    /**
     * Handle frontend user login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('frontend')->attempt($credentials, $request->remember)) {
            return redirect()->intended('/')->with('success', 'Logged in successfully!');
        }

        return back()->with('error', 'Invalid email or password.');
    }

    /**
     * Logout frontend user
     */
    public function logout()
    {
        Auth::guard('frontend')->logout();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}
