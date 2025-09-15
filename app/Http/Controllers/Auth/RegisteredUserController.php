<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $accessCodeRoleMap = [
            'ADMIN123' => 'admin',
            'SUPERADMIN456' => 'super_admin',
        ];

        try {
            // Validate the request
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => ['required', 'confirmed', Password::min(8)],
                'access_code' => 'required|string|in:' . implode(',', array_keys($accessCodeRoleMap)),
            ]);

            // Get the role based on access code
            $role = $accessCodeRoleMap[$validated['access_code']];

            // Create user within a database transaction
            DB::beginTransaction();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $role,
            ]);

            // Fire the Registered event
            event(new Registered($user));

            DB::commit();

            // Log successful registration
            Log::info('User registered successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $role
            ]);

            return redirect()->route('login')->with('success', 'Account created successfully. You can now log in.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            return back()->withErrors($e->validator)->withInput($request->except(['password', 'password_confirmation']));
            
        } catch (\Exception $e) {
            DB::rollback();
            
            // Log the error
            Log::error('User registration failed', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? 'unknown'
            ]);

            return back()->with('error', 'Registration failed. Please try again.')->withInput($request->except(['password', 'password_confirmation']));
        }
    }
}