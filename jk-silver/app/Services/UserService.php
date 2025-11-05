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
     * Get all users with optional filters
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getFilteredUsers(array $filters = [], int $perPage = 15)
    {
        $query = $this->userRepository->getModel()->newQuery();

        // Apply search filter
        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('email', 'like', $search);
            });
        }

        // Apply role filter
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        // Apply status filter
        if (isset($filters['status'])) {
            $isActive = $filters['status'] === 'active' ? 1 : 0;
            $query->where('is_active', $isActive);
        }

        return $query->paginate($perPage);
    }

    /**
     * Get all users (kept for backward compatibility)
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

    /**
     * Create a new user
     */
    public function createUser(array $data): User
    {
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => $data['role'] ?? 'user',
            'is_active' => isset($data['is_active']) ? (bool)$data['is_active'] : false,
        ];

        return $this->userRepository->create($userData);
    }

    /**
     * Get trashed users
     */
    public function getTrashedUsers(int $perPage = 15)
    {
        return User::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Delete a user (soft delete)
     */
    public function deleteUser(User $user): bool
    {
        return $this->userRepository->delete($user);
    }

    /**
     * Restore a trashed user
     */
    public function restoreUser(string $id): bool
    {
        $user = User::withTrashed()->find($id);
        
        if (!$user) {
            return false;
        }

        return $user->restore();
    }
}
