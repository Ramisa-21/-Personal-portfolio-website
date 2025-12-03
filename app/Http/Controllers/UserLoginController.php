<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserLoginController extends Controller
{
    // Show the user login form
    public function showLoginForm()
    {
        return view('auth.user_login');
    }

    // Handle user login request
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('web')->attempt($credentials)) {
            return redirect()->intended('dashboard');  // Redirect to user dashboard
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Show the user registration form
    public function showRegistrationForm()
    {
        return view('auth.user_register');
    }

    // Handle user registration request
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.login');
    }

    // User logout
    public function logout(Request $request)
    {
        Auth::logout();  
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 
        return redirect()->route('user.login'); 
    }

}
