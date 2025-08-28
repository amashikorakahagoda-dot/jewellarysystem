<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\UsersManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    // Show all users
    public function index()
    {
        // Get all users from user_management table
        $users = UsersManagement::all();
          $users = UsersManagement::paginate(6);
        // Pass data to view
        return view('superadmin.users.index', compact('users'));
    }

    // Show create form
    public function create()
    {
        return view('superadmin.users.create');
    }

    // Store new user
public function store(Request $request) {
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_management,email',
            'role' => 'required|string',
            'store' => 'required|string', 
            'temp_password' => 'required|string|min:6',
        ]);

        $user = new UsersManagement();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->store = $request->store;
        $user->password = bcrypt($request->temp_password);
        $user->permissions = json_encode($request->permissions ?? []);
        $user->status = 1;
        $user->save();

        // Check if it's an AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User added successfully!',
                'user_id' => $user->id
            ]);
        }

        return redirect()->back()->with('success', 'User added successfully!');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        return back()->withErrors($e->errors())->withInput();
        
    } catch (\Exception $e) {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
        return back()->with('error', 'An error occurred while adding the user.');
    }
}
    // Show edit form
    public function edit($id)
    {
        $user = UsersManagement::findOrFail($id); // ← Use your model

        $allPermissions = [
            'view_users',
            'edit_users',
            'delete_users',
            'manage_inventory',
            'process_sales',
            // Add all permissions you need
        ];

        return view('superadmin.users.edit', compact('user', 'allPermissions'));

        $user = User::create($request->all());

    // Log activity
    ActivityController::log('added new user', $user->name, 'bi-person-plus-fill', '#3b82f6');

    return redirect()->route('users.index')->with('success', 'User added successfully');

    }
    
public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    // validate inputs
    $validated = $request->validate([
        'name'        => 'required|string|max:255',
        'email'       => 'required|email|unique:users,email,' . $user->id,
        'role'        => 'required|string',
        'store'       => 'required|string',
        'permissions' => 'nullable|array',
    ]);

    // update values
    $user->name        = $validated['name'];
    $user->email       = $validated['email'];
    $user->role        = $validated['role'];
    $user->store       = $validated['store'];
    $user->permissions = json_encode($validated['permissions'] ?? []); // save as JSON

    $user->save();

    return redirect()->route('superadmin.users.index')
                     ->with('success', 'User updated successfully!');
}


    // Delete user
    public function destroy($id)
    {
        $user = UsersManagement::findOrFail($id);
        $user->delete();

        return redirect()->route('superadmin.users.index')->with('success', 'User deleted successfully.');
    }
}