<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;

class UserService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users
     */
    public function getAllUsers(int $perPage = 15)
    {
        return $this->userRepository->paginate($perPage);
    }

    /**
     * Get user by ID
     */
    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    /**
     * Update user
     */
    public function updateUser(User $user, array $data): bool
    {
        return $this->userRepository->update($user, [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);
    }

    /**
     * Activate user
     */
    public function activateUser(User $user): bool
    {
        return $this->userRepository->update($user, ['is_active' => true]);
    }

    /**
     * Deactivate user
     */
    public function deactivateUser(User $user): bool
    {
        return $this->userRepository->update($user, ['is_active' => false]);
    }

    /**
     * Get active users
     */
    public function getActiveUsers()
    {
        return $this->userRepository->getActiveUsers();
    }

    /**
     * Get users by role
     */
    public function getUsersByRole(string $role)
    {
        return $this->userRepository->getUsersByRole($role);
    }
}
