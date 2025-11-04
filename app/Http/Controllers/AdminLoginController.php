<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    public function dashbord(){
        return view('auth.dashboard');
    }
    public function welcome(){
        return view('auth.welcome');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
    
        if (Auth::attempt($credentials)) {
            if (Auth::user()->role === 'admin') {
                // Remove the dd() call from here
                return redirect()->intended('/admin/dashboard');
            } elseif (Auth::user()->role === 'customer') {
                return redirect('/web/welcome');
            } else {
                Auth::logout();
                return back()->withErrors(['email' => 'You are not allowed to login from here']);
            }
        }
    
        return back()->withErrors(['email' => 'Invalid credentials']);
    }
    

    public function logout(Request $request)
    {
        Auth::logout();

        // Redirect to login page
        return redirect('/');
    }
}
