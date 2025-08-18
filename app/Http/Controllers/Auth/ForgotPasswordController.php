<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetCodeMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /**
     * Show the password recovery form.
     *
     * @return \Illuminate\View\View
     */
    public function showForgotForm()
    {
        return view('auth.forgot');
    }

    /**
     * Send password reset email with verification code.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'role' => 'required|in:Admin,Super Admin'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        // Check if user exists with the specified role
        $user = User::where('email', $request->email)
                   ->where('role', $request->role)
                   ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'No account found with this email and role combination.'
            ], 404);
        }

        // Delete any existing tokens for this email
        PasswordResetToken::where('email', $request->email)->delete();

        // Generate verification code and token
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $token = Str::random(64);

        // Create new password reset token
        $resetToken = PasswordResetToken::create([
            'email' => $request->email,
            'token' => $token,
            'code' => $code,
            'expires_at' => Carbon::now()->addMinutes(15) // 15 minutes expiry
        ]);

        // Send email with verification code
        try {
            Mail::to($request->email)->send(new PasswordResetCodeMail($code, $user->name ?? 'Admin'));
            
            return response()->json([
                'success' => true,
                'message' => 'Verification code sent to your email address.'
            ]);
        } catch (\Exception $e) {
            // Delete the token if email fails
            $resetToken->delete();
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to send email. Please try again later.'
            ], 500);
        }
    }

    /**
     * Verify the 6-digit code.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        $resetToken = PasswordResetToken::where('email', $request->email)
                                      ->where('code', $request->code)
                                      ->where('is_used', false)
                                      ->first();

        if (!$resetToken) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid verification code.'
            ], 400);
        }

        if ($resetToken->isExpired()) {
            $resetToken->delete();
            return response()->json([
                'success' => false,
                'error' => 'Verification code has expired. Please request a new one.'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Code verified successfully.',
            'token' => $resetToken->token
        ]);
    }

    /**
     * Reset the password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        $resetToken = PasswordResetToken::where('email', $request->email)
                                      ->where('token', $request->token)
                                      ->where('is_used', false)
                                      ->first();

        if (!$resetToken) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid reset token.'
            ], 400);
        }

        if ($resetToken->isExpired()) {
            $resetToken->delete();
            return response()->json([
                'success' => false,
                'error' => 'Reset token has expired. Please start the process again.'
            ], 400);
        }

        // Find the user and update password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'User not found.'
            ], 404);
        }

        // Update user password
        $user->password = Hash::make($request->password);
        $user->save();

        // Mark token as used
        $resetToken->is_used = true;
        $resetToken->save();

        // Optionally, delete all tokens for this email
        PasswordResetToken::where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password has been reset successfully.'
        ]);
    }

    /**
     * Resend verification code.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resendCode(Request $request)
    {
        return $this->sendResetLinkEmail($request);
    }

}