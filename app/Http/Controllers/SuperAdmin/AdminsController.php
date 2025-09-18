<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;

class AdminsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    public function index()
    {
        $admins = User::where('role', 'admin')->paginate(6);
        return view('superadmin.admins.index', compact('admins'));
    }

    public function create()
    {
        Log::debug('Super Admin accessed create admin form');
        return view('superadmin.admins.create');
    }

    public function store(Request $request)
    {
        Log::debug('AdminsController store method called', ['input' => $request->all()]);

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => ['required', 'confirmed', Password::min(8)],
                'role' => 'required|in:admin',
            ]);

            Log::debug('Validation passed', ['validated' => $request->all()]);

            // Ensure only Super Admins can create Admins
            if (Auth::user()->role !== 'super_admin') {
                Log::warning('Non-Super Admin attempted to create admin', ['user_id' => Auth::id()]);
                return back()->with('error', 'Only Super Admins can create Admins.')->withInput($request->except(['password', 'password_confirmation']));
            }

            // Create admin within a database transaction
            Log::debug('Attempting to create admin user');
            DB::beginTransaction();

            $admin = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            Log::debug('Admin user created successfully', ['user_id' => $admin->id]);

            DB::commit();

            // Log successful creation
            Log::info('Admin user created successfully', [
                'user_id' => $admin->id,
                'email' => $admin->email,
                'role' => $request->role
            ]);

            return redirect()->route('superadmin.admins.index')->with('success', 'Admin created successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', ['errors' => $e->errors()]);
            return back()->withErrors($e->validator)->withInput($request->except(['password', 'password_confirmation']));
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Admin creation failed', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? 'unknown',
                'stack' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Admin creation failed: ' . $e->getMessage())->withInput($request->except(['password', 'password_confirmation']));
        }
    }
}