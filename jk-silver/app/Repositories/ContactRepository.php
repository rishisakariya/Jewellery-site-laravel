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

    /**
     * Get filtered contacts
     */
    public function getFilteredContacts(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with('user');

        // Search filter
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('phone', 'like', '%' . $filters['search'] . '%');
            });
        }

        // Date from filter
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        // Date to filter
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')
                    ->paginate($perPage);
    }
}
