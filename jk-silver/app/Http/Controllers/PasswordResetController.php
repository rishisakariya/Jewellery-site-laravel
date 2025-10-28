<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PasswordResetController extends Controller
{
    /**
     * Show the form to request a password reset OTP.
     */
    public function showRequestForm(): View
    {
        return view('auth.passwords.request');
    }

    /**
     * Send OTP to the user's email.
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Delete any existing OTP entries for this user before creating new one
        $user->passwordReset()->delete();

        // Create new OTP token (expires in 15 minutes, is_active = 0 means not used yet)
        $user->passwordReset()->create([
            'otp' => $otp,
            'is_active' => 0,
            'expires_at' => now()->addMinutes(15),
        ]);

        // Send email directly using Mail facade
        try {
            Mail::send('emails.password-reset-otp', ['otp' => $otp], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Password Reset OTP - ' . config('app.name'));
            });

            // Store user ID in session (not flash)
            session(['password_reset_user_id' => $user->id]);

            return redirect()
                ->route('password.reset.form')
                ->with('success', 'A 6-digit OTP has been sent to your email address.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to send OTP. Please try again later.');
        }
    }

    /**
     * Show the form to reset password with OTP.
     */
    public function showResetForm(): View|RedirectResponse
    {
        $userId = session('password_reset_user_id');
        
        if (!$userId) {
            return redirect()->route('password.request')
                ->with('error', 'Please request a password reset first.');
        }

        $user = User::find($userId);
        
        if (!$user) {
            session()->forget('password_reset_user_id');
            return redirect()->route('password.request')
                ->with('error', 'Invalid session. Please request a password reset again.');
        }

        return view('auth.passwords.reset', ['email' => $user->email]);
    }

    /**
     * Resend OTP to the user's email.
     */
    public function resendOtp(): RedirectResponse
    {
        $userId = session('password_reset_user_id');
        
        if (!$userId) {
            return redirect()->route('password.request')
                ->with('error', 'Please request a password reset first.');
        }

        $user = User::find($userId);
        
        if (!$user) {
            session()->forget('password_reset_user_id');
            return redirect()->route('password.request')
                ->with('error', 'Invalid session. Please request a password reset again.');
        }

        // Generate new 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Delete any existing OTP entries for this user
        $user->passwordReset()->delete();

        // Create new OTP token (expires in 15 minutes)
        $user->passwordReset()->create([
            'otp' => $otp,
            'is_active' => 0,
            'expires_at' => now()->addMinutes(15),
        ]);

        // Send email directly using Mail facade
        try {
            Mail::send('emails.password-reset-otp', ['otp' => $otp], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Password Reset OTP - ' . config('app.name'));
            });

            return redirect()
                ->route('password.reset.form')
                ->with('success', 'A new OTP has been sent to your email address.');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to resend OTP. Please try again later.');
        }
    }

    /**
     * Reset the password using OTP.
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Get user from session
        $userId = session('password_reset_user_id');
        
        if (!$userId) {
            return redirect()->route('password.request')
                ->with('error', 'Invalid session. Please request a password reset.');
        }

        // Find user with their latest valid password reset token
        $user = User::with('latestPasswordReset')
            ->where('email', $request->email)
            ->where('id', $userId)
            ->firstOrFail();

        // Check if OTP token exists
        $resetToken = $user->latestPasswordReset;
        
        if (!$resetToken) {
            return back()
                ->withInput()
                ->with('error', 'Invalid OTP. Please request a new one.');
        }

        // Check if OTP has expired
        if ($resetToken->isExpired()) {
            return back()
                ->withInput()
                ->with('error', 'The OTP has expired. Please request a new one.');
        }

        // Check if OTP has already been used
        if ($resetToken->is_active) {
            return back()
                ->withInput()
                ->with('error', 'This OTP has already been used. Please request a new one.');
        }

        // Check if OTP matches
        if (!$resetToken->verifyOtp($request->otp)) {
            return back()
                ->withInput()
                ->with('error', 'The OTP you entered is incorrect.');
        }

        // Update the user's password using relationship
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Keep the reset token inactive until user logs in
        // is_active will be set to 1 when user successfully logs in after reset

        // Clear the session
        session()->forget('password_reset_user_id');

        return redirect()
            ->route('login')
            ->with('success', 'Your password has been reset successfully. Please login with your new password.');
    }
}
