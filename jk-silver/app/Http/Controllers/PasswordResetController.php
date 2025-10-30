<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordReset\SendOtpRequest;
use App\Http\Requests\PasswordReset\ResetPasswordRequest;
use App\Services\PasswordResetService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PasswordResetController extends Controller
{
    protected PasswordResetService $passwordResetService;

    public function __construct(PasswordResetService $passwordResetService)
    {
        $this->passwordResetService = $passwordResetService;
    }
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
    public function sendOtp(SendOtpRequest $request): RedirectResponse
    {
        $result = $this->passwordResetService->sendOtp($request->input('email'));

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        // Store user ID in session
        session(['password_reset_user_id' => $result['user_id']]);

        return redirect()
            ->route('password.reset.form')
            ->with('success', $result['message']);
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

        $result = $this->passwordResetService->verifyUserSession($userId);

        if (!$result['success']) {
            if ($result['clear_session'] ?? false) {
                session()->forget('password_reset_user_id');
            }
            return redirect()->route('password.request')
                ->with('error', $result['message']);
        }

        return view('auth.passwords.reset', ['email' => $result['user']->email]);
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

        $result = $this->passwordResetService->resendOtp($userId);

        if (!$result['success']) {
            if ($result['clear_session'] ?? false) {
                session()->forget('password_reset_user_id');
                return redirect()->route('password.request')
                    ->with('error', $result['message']);
            }
            return back()->with('error', $result['message']);
        }

        return redirect()
            ->route('password.reset.form')
            ->with('success', $result['message']);
    }

    /**
     * Reset the password using OTP.
     */
    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        // Get user from session
        $userId = session('password_reset_user_id');

        if (!$userId) {
            return redirect()->route('password.request')
                ->with('error', 'Invalid session. Please request a password reset.');
        }

        $result = $this->passwordResetService->resetPassword(
            $request->input('email'),
            $userId,
            $request->input('otp'),
            $request->input('password')
        );

        if (!$result['success']) {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }

        // Clear the session
        session()->forget('password_reset_user_id');

        return redirect()
            ->route('login')
            ->with('success', $result['message']);
    }
}
