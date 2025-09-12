<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\UsersManagement;
use App\Models\ActivityLog;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    // Show all users
    public function index()
    {
        $users = UsersManagement::paginate(6);

        // Get the latest 5 activities
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('superadmin.users.index', compact('users', 'recentActivities'));
    }

    // Show create form
    public function create()
    {
        return view('superadmin.users.create');
    }

    // Store new user
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:user_management,email',
                'role' => 'required|string|in:Super Admin,Admin,Inventory Manager,Sales Associate',
                'store' => 'required|string|in:Colombo,Kandy,Galle,Kurunagala,Online Store,All Locations',
                'temp_password' => 'required|string|min:6',
                'permissions' => 'nullable|array',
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

            // Log activity
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'added user',
                'target' => $user->name,
                'icon' => 'bi-person-plus-fill',
                'color' => '#22c55e',
            ]);

            // Notification with user_id
            Notification::create([
                'user_id' => auth()->id(), // <-- important
                'type' => 'user_management',
                'message' => "User '{$user->name}' has been added by " . auth()->user()->name,
                'is_read' => false,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User added successfully!',
                    'user_id' => $user->id
                ]);
            }

            return redirect()->route('users.index')->with('success', 'User added successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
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
        $user = UsersManagement::findOrFail($id);
        return view('superadmin.users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        try {
            $user = UsersManagement::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::unique('user_management', 'email')->ignore($user->id)],
                'role' => 'required|string|in:Super Admin,Admin,Inventory Manager,Sales Associate',
                'store' => 'required|string|in:Colombo,Kandy,Galle,Kurunagala,Online Store,All Locations',
                'temp_password' => 'nullable|string|min:6',
                'permissions' => 'nullable|array',
            ]);

            $user->name = $request->name;
            $user->email = $request->email;
            $user->role = $request->role;
            $user->store = $request->store;

            if ($request->filled('temp_password')) {
                $user->password = bcrypt($request->temp_password);

                // Log password reset
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'reset password for user',
                    'target' => $user->name,
                    'icon' => 'bi-key-fill',
                    'color' => '#f59e0b',
                ]);

                Notification::create([
                    'user_id' => auth()->id(),
                    'type' => 'user_management',
                    'message' => "Password for user '{$user->name}' has been reset by " . auth()->user()->name,
                    'is_read' => false,
                ]);
            }

            $user->permissions = json_encode($request->permissions ?? []);
            $user->save();

            // Log update activity
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'updated user',
                'target' => $user->name,
                'icon' => 'bi-pencil-square',
                'color' => '#3b82f6',
            ]);

            Notification::create([
                'user_id' => auth()->id(),
                'type' => 'user_management',
                'message' => "User '{$user->name}' has been updated by " . auth()->user()->name,
                'is_read' => false,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User updated successfully!'
                ]);
            }

            return redirect()->route('users.index')
                ->with('success', 'User updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'An error occurred while updating the user.');
        }
    }

    // Delete user
    public function destroy($id)
    {
        try {
            $user = UsersManagement::findOrFail($id);
            $name = $user->name;
            $user->delete();

            // Log delete activity
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'deleted user',
                'target' => $name,
                'icon' => 'bi-trash-fill',
                'color' => '#ef4444',
            ]);

            Notification::create([
                'user_id' => auth()->id(),
                'type' => 'user_management',
                'message' => "User '{$name}' has been deleted by " . auth()->user()->name,
                'is_read' => false,
            ]);

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User deleted successfully!'
                ]);
            }

            return redirect()->route('users.index')->with('success', 'User deleted successfully!');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'An error occurred while deleting the user.');
        }
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:user_management,email',
                'password' => 'required|string|min:6',
            ]);

            $user = UsersManagement::where('email', $request->email)->first();
            $user->password = bcrypt($request->password);
            $user->save();

            // Log password reset activity
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'reset password for user',
                'target' => $user->name,
                'icon' => 'bi-key-fill',
                'color' => '#f59e0b',
            ]);

            Notification::create([
                'user_id' => auth()->id(),
                'type' => 'user_management',
                'message' => "Password for user '{$user->name}' has been reset by " . auth()->user()->name,
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    // Fetch recent activities
    public function recentActivities()
    {
        $activities = ActivityLog::latest()->take(5)->get()->map(function ($activity) {
            return [
                'actor' => $activity->user ? $activity->user->name : 'System',
                'action' => $activity->action,
                'target' => $activity->target,
                'icon' => $activity->icon,
                'color' => $activity->color,
                'created_at' => $activity->created_at,
            ];
        });

        return response()->json($activities);
    }

    public function allActivities()
    {
        $activities = ActivityLog::with('user')
            ->latest()
            ->paginate(10);

        return view('superadmin.activities', compact('activities'));
    }

    public function fetchRecentActivities()
    {
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();

        return response()->json($recentActivities);
    }

    // -----------------------------
    // Notification methods
    // -----------------------------

    // Get recent notifications
    public function getRecent()
    {
        $notifications = Notification::where('type', 'user_management')
            ->latest()
            ->take(5)
            ->get();

        return response()->json($notifications);
    }

    // Mark notifications as read
    public function markAsRead(Request $request)
    {
        Notification::whereIn('id', $request->ids)->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
