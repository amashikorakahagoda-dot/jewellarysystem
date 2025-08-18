<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('login'); // This should be your login.blade.php
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,super_admin'
        ]);

        // Get credentials
        $credentials = $request->only('email', 'password');
        $role = $request->input('role');

        // Attempt to authenticate
        if (Auth::attempt($credentials, $request->has('remember'))) {
            $user = Auth::user();
            
            // Check if user has the correct role (if you have role column)
            if (isset($user->role) && $user->role === $role) {
                // Redirect based on role
                if ($role === 'Admin') {
                    return redirect()->route('admin.dashboard');
                } elseif ($role === 'Super Admin') {
                    return redirect()->route('superadmin.dashboard');
                }
            } else {
                // For now, redirect regardless of role (remove this later)
                if ($role === 'Admin') {
                    return redirect()->route('admin.dashboard');
                } elseif ($role === 'Super Admin') {
                    return redirect()->route('superadmin.dashboard');
                }
            }
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->except('password'));
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}