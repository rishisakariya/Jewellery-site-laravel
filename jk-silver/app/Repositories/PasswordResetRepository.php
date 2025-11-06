<?php

namespace App\Repositories;

use App\Models\PasswordReset;
use App\Models\User;

class PasswordResetRepository extends BaseRepository
{
    public function __construct(PasswordReset $model)
    {
        parent::__construct($model);
    }

    /**
     * Find user by email - only active users that are not soft-deleted
     */
    public function findUserByEmail(string $email): ?User
    {
        return User::where('email', $email)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * Get user by ID - only active users that are not soft-deleted
     */
    public function getUserById(int $userId): ?User
    {
        return User::where('id', $userId)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * Get user with latest password reset token - only active users that are not soft-deleted
     */
    public function getUserWithLatestReset(string $email, int $userId): ?User
    {
        return User::with('latestPasswordReset')
            ->where('email', $email)
            ->where('id', $userId)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * Delete user's password reset tokens
     */
    public function deleteUserTokens(int $userId): bool
    {
        return PasswordReset::where('user_id', $userId)->delete();
    }

    /**
     * Create password reset token
     */
    public function createToken(int $userId, string $otp, int $expiryMinutes = 15): PasswordReset
    {
        return $this->create([
            'user_id' => $userId,
            'otp' => $otp,
            'is_active' => 0,
            'expires_at' => now()->addMinutes($expiryMinutes),
        ]);
    }

    /**
     * Mark token as active (used)
     */
    public function markTokenAsActive(PasswordReset $token): bool
    {
        return $this->update($token, ['is_active' => 1]);
    }

    /**
     * Update user password
     */
    public function updateUserPassword(User $user, string $hashedPassword): bool
    {
        return $user->update(['password' => $hashedPassword]);
    }
}
