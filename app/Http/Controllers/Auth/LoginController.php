<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

<<<<<<< HEAD
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,super_admin',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $user = Auth::user();
            if ($user && isset($user->role)) {
                if ($user->role === $request->role) {
                    Log::info('Login successful', ['email' => $user->email, 'role' => $user->role]);
                    if ($user->role === 'admin') {
                        return redirect()->intended(route('admin.dashboard'));
                    } elseif ($user->role === 'super_admin') {
                        return redirect()->intended(route('superadmin.dashboard'));
                    }
=======
   public function login(Request $request)
{
    Log::info('Login attempt', ['input' => $request->all()]);
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'role' => 'required|in:admin,super_admin',
    ]);

    $credentials = $request->only('email', 'password');
    Log::info('Credentials for Auth::attempt', ['credentials' => $credentials]);

    if (Auth::attempt($credentials, $request->has('remember'))) {
        $user = Auth::user();
        Log::info('Auth::attempt succeeded', ['email' => $user->email, 'role' => $user->role]);
        if ($user && isset($user->role)) {
            if ($user->role === $request->role) {
                Log::info('Login successful', ['email' => $user->email, 'role' => $user->role]);
                if ($user->role === 'admin') {
                    return redirect()->intended(route('admin.dashboard'));
                } elseif ($user->role === 'super_admin') {
                    return redirect()->intended(route('superadmin.dashboard'));
>>>>>>> migara
                }
                Auth::logout();
                Log::warning('Role mismatch', ['email' => $user->email, 'formRole' => $request->role, 'dbRole' => $user->role]);
                return back()->withErrors([
                    'role' => 'The selected role does not match your account.',
                ])->withInput($request->except('password'));
            }
            Auth::logout();
<<<<<<< HEAD
            Log::warning('User has no role assigned', ['email' => $request->email]);
            return back()->withErrors([
                'email' => 'Your account is not properly configured.',
            ])->withInput($request->except('password'));
        }

        Log::error('Login failed: Invalid credentials', ['email' => $request->email]);
=======
            Log::warning('Role mismatch', ['email' => $user->email, 'formRole' => $request->role, 'dbRole' => $user->role]);
            return back()->withErrors([
                'role' => 'The selected role does not match your account.',
            ])->withInput($request->except('password'));
        }
        Auth::logout();
        Log::warning('User has no role assigned', ['email' => $request->email]);
>>>>>>> migara
        return back()->withErrors([
            'email' => 'Your account is not properly configured.',
        ])->withInput($request->except('password'));
    }

<<<<<<< HEAD
=======
    Log::error('Login failed: Invalid credentials', ['email' => $request->email]);
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->except('password'));
}

>>>>>>> migara
    public function logout(Request $request)
    {
        Log::info('User logged out', ['email' => Auth::user()->email ?? 'unknown']);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}