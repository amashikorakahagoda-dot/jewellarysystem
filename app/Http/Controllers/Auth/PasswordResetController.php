<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class PasswordResetController extends Controller
{
    // Show the forgot password form
    public function showForgotForm()
    {
        return view('auth.forgot');
    }

    // Step 1: Send reset code
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'role' => 'required|in:admin,super_admin',
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', $request->role)
                    ->first();

        if (!$user) {
            return response()->json(['success' => false, 'error' => 'No account found with this email and role.'], 404);
        }

        // Generate a 6-digit code and token
        $code = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $token = Str::random(60);

        // Store in password_resets table
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email, 'role' => $request->role],
            ['token' => $token, 'code' => $code, 'created_at' => now()]
        );

        // Send email with the code
        Mail::send('emails.reset_code', ['code' => $code], function ($message) use ($request) {
            $message->to($request->email)->subject('Password Reset Code');
        });

        return response()->json(['success' => true, 'message' => 'Verification code sent to your email.']);
    }

    // Step 2: Verify code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);

        $reset = DB::table('password_resets')
                   ->where('email', $request->email)
                   ->where('code', $request->code)
                   ->first();

        if (!$reset || now()->diffInMinutes($reset->created_at) > 60) {
            return response()->json(['success' => false, 'error' => 'Invalid or expired code.'], 400);
        }

        return response()->json(['success' => true, 'token' => $reset->token]);
    }

    // Step 3: Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required',
        ]);

        $reset = DB::table('password_resets')
                   ->where('email', $request->email)
                   ->where('token', $request->token)
                   ->first();

        if (!$reset || now()->diffInMinutes($reset->created_at) > 60) {
            return response()->json(['success' => false, 'error' => 'Invalid or expired token.'], 400);
        }

        $user = User::where('email', $request->email)
                    ->where('role', $reset->role)
                    ->first();

        if (!$user) {
            return response()->json(['success' => false, 'error' => 'User not found.'], 404);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the reset token
        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json(['success' => true, 'message' => 'Password successfully reset.']);
    }

    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }
}