<?php

namespace App\Repositories;

use App\Models\Contact;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository extends BaseRepository
{
    public function __construct(Contact $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all contacts with user relationship, paginated
     */
    public function getAllWithUser(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Find contact with user relationship
     */
    public function findWithUser(int $id): ?Contact
    {
        return $this->model->with('user')->find($id);
    }

    /**
     * Create contact submission
     */
    public function createContact(array $data): Contact
    {
        return $this->create($data);
    }
}
