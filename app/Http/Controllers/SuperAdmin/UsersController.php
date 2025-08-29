<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\UsersManagement;
use App\Models\RecentActivity;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    // Show all users
    public function index()
    {
        $users = UsersManagement::paginate(6);
        return view('superadmin.users.index', compact('users'));
    }

    // Show create form
    public function create()
    {
        return view('superadmin.users.create');
    }

    // Store new user
    public function store(Request $request)
    {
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

        // Log activity: Add user
        RecentActivity::create([
            'actor_id' => auth()->id() ?? null,
            'action' => 'Added user',
            'target' => $user->name,
            'icon' => 'bi-person-plus', // plus icon
            'color' => '#4299e1',       // blue background
        ]);

        return redirect()->back()->with('success', 'User added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $user = UsersManagement::findOrFail($id);
        return view('superadmin.users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = UsersManagement::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_management,email,' . $user->id,
            'role' => 'required|string',
            'store' => 'required|string',
            'status' => 'required|boolean',
            'permissions' => 'nullable|array',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'store' => $validated['store'],
            'status' => $validated['status'],
            'permissions' => json_encode($validated['permissions'] ?? []),
        ]);

        // Log activity: Update user
        RecentActivity::create([
            'actor_id' => auth()->id() ?? null,
            'action' => 'Updated user',
            'target' => $user->name,
           'icon' => 'bi-key',       // the icon class
'color' => '#a52a2a',     // background circle color (brown)
'icon_color' => '#facc15', // icon color (yellow)

        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function destroy($id)
    {
        $user = UsersManagement::findOrFail($id);
        $userName = $user->name;
        $user->delete();

        // Log activity: Delete user
        RecentActivity::create([
            'actor_id' => auth()->id() ?? null,
            'action' => 'Deleted user',
            'target' => $userName,
            'icon' => 'bi-x-circle', // cross icon
            'color' => '#ef4444',     // red background
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'User deleted successfully.');
    }
}
