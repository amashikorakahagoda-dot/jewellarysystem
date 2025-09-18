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
    public function __construct()
    {
        // No middleware to allow unauthenticated users for Super Admin registration
    }

    public function create()
    {
        Log::debug('Registration form accessed via create method');
        return view('auth.register');
    }

    public function store(Request $request)
    {
        Log::debug('Store method called', ['input' => $request->all()]);

        $accessCodeRoleMap = [
            'SUPERADMIN456' => 'super_admin',
        ];

        try {
            // Define validation rules
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => ['required', 'confirmed', Password::min(8)],
                'role' => 'required|in:super_admin',
                'access_code' => 'required|string|in:' . implode(',', array_keys($accessCodeRoleMap)),
            ];

            // Validate the request
            Log::debug('Validating request input', ['rules' => $rules]);
            $validated = $request->validate($rules);
            Log::debug('Validation passed', ['validated' => $validated]);

            // Block authenticated users
            if (Auth::check()) {
                Log::warning('Authenticated user attempted to access public registration', ['user_id' => Auth::id()]);
                return back()->with('error', 'Please use the Super Admin dashboard to register Admins.')->withInput($request->except(['password', 'password_confirmation']));
            }

            // Verify access code
            if (!array_key_exists($validated['access_code'], $accessCodeRoleMap)) {
                Log::warning('Invalid access code provided', ['access_code' => $validated['access_code']]);
                return back()->withErrors(['access_code' => 'Invalid access code.'])->withInput($request->except(['password', 'password_confirmation']));
            }

            // Create user within a database transaction
            Log::debug('Attempting to create Super Admin user');
            DB::beginTransaction();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            Log::debug('Super Admin user created successfully', ['user_id' => $user->id]);

            // Fire the Registered event
            event(new Registered($user));

            DB::commit();

            // Log successful registration
            Log::info('Super Admin user registered successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $validated['role']
            ]);

            return redirect()->route('login')->with('success', 'Super Admin account created successfully. You can now log in.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return back()->withErrors($e->validator)->withInput($request->except(['password', 'password_confirmation']));
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Super Admin registration failed', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? 'unknown',
                'stack' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Registration failed: ' . $e->getMessage())->withInput($request->except(['password', 'password_confirmation']));
        }
    }
}