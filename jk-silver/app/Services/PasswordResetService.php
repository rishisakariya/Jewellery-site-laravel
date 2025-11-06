<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\PasswordResetRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetService
{
    protected PasswordResetRepository $passwordResetRepository;

    public function __construct(PasswordResetRepository $passwordResetRepository)
    {
        $this->passwordResetRepository = $passwordResetRepository;
    }

    /**
     * Send OTP to user's email
     */
    public function sendOtp(string $email): array
    {
        $user = $this->passwordResetRepository->findUserByEmail($email);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'This email address is not registered or the account is inactive. Please contact support if you believe this is an error.'
            ];
        }

        // Generate OTP
        $otp = $this->generateOtp();

        // Delete existing tokens for this user
        $this->passwordResetRepository->deleteUserTokens($user->id);

        // Create new OTP token
        $this->passwordResetRepository->createToken($user->id, $otp, 15);

        // Send email
        $emailSent = $this->sendOtpEmail($user, $otp);

        if (!$emailSent) {
            return [
                'success' => false,
                'message' => 'Failed to send OTP. Please try again later.'
            ];
        }

        return [
            'success' => true,
            'user_id' => $user->id,
            'message' => 'A 6-digit OTP has been sent to your email address.'
        ];
    }

    /**
     * Resend OTP to user's email
     */
    public function resendOtp(int $userId): array
    {
        $user = $this->passwordResetRepository->getUserById($userId);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid session. Please request a password reset again.',
                'clear_session' => true
            ];
        }

        // Generate new OTP
        $otp = $this->generateOtp();

        // Delete existing tokens
        $this->passwordResetRepository->deleteUserTokens($user->id);

        // Create new OTP token
        $this->passwordResetRepository->createToken($user->id, $otp, 15);

        // Send email
        $emailSent = $this->sendOtpEmail($user, $otp);

        if (!$emailSent) {
            return [
                'success' => false,
                'message' => 'Failed to resend OTP. Please try again later.'
            ];
        }

        return [
            'success' => true,
            'message' => 'A new OTP has been sent to your email address.'
        ];
    }

    /**
     * Verify user session
     */
    public function verifyUserSession(int $userId): array
    {
        $user = $this->passwordResetRepository->getUserById($userId);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid session. Please request a password reset again.',
                'clear_session' => true
            ];
        }

        return [
            'success' => true,
            'user' => $user
        ];
    }

    /**
     * Reset password with OTP
     */
    public function resetPassword(string $email, int $userId, string $otp, string $newPassword): array
    {
        // Get user with latest password reset token
        $user = $this->passwordResetRepository->getUserWithLatestReset($email, $userId);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid session. Please request a password reset.'
            ];
        }

        // Check if OTP token exists
        $resetToken = $user->latestPasswordReset;

        if (!$resetToken) {
            return [
                'success' => false,
                'message' => 'Invalid OTP. Please request a new one.'
            ];
        }

        // Check if OTP has expired
        if ($resetToken->isExpired()) {
            return [
                'success' => false,
                'message' => 'The OTP has expired. Please request a new one.'
            ];
        }

        // Check if OTP has already been used
        if ($resetToken->is_active) {
            return [
                'success' => false,
                'message' => 'This OTP has already been used. Please request a new one.'
            ];
        }

        // Check if OTP matches
        if (!$resetToken->verifyOtp($otp)) {
            return [
                'success' => false,
                'message' => 'The OTP you entered is incorrect.'
            ];
        }

        // Update the user's password
        $hashedPassword = Hash::make($newPassword);
        $this->passwordResetRepository->updateUserPassword($user, $hashedPassword);

        // Note: is_active is kept as 0 and can be set to 1 when user logs in

        return [
            'success' => true,
            'message' => 'Your password has been reset successfully. Please login with your new password.'
        ];
    }

    /**
     * Generate 6-digit OTP
     */
    protected function generateOtp(): string
    {
        return str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Send OTP email to user
     */
    protected function sendOtpEmail(User $user, string $otp): bool
    {
        try {
            Mail::send('emails.password-reset-otp', ['otp' => $otp], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Password Reset OTP - ' . config('app.name'));
            });

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
