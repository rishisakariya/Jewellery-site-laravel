<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Get active users
     */
    public function getActiveUsers()
    {
        return $this->model->where('is_active', true)->get();
    }

    /**
     * Get users by role
     */
    public function getUsersByRole(string $role)
    {
        return $this->model->where('role', $role)->get();
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email)
    {
        return $this->model->where('email', $email)->exists();
    }
}
