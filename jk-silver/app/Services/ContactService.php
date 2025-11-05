<?php

namespace App\Services;

use App\Models\Contact;
use App\Repositories\ContactRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactService
{
    protected ContactRepository $contactRepository;

    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    /**
     * Get all contacts with pagination
     */
    public function getAllContacts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->contactRepository->getAllWithUser($perPage);
    }

    /**
     * Get filtered contacts
     */
    public function getFilteredContacts(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->contactRepository->getFilteredContacts($filters, $perPage);
    }

    /**
     * Get contact by ID
     */
    public function getContact(int $id): ?Contact
    {
        return $this->contactRepository->findWithUser($id);
    }

    /**
     * Create contact submission
     */
    public function createContact(int $userId, string $userEmail, array $data): Contact
    {
        $contactData = [
            'user_id' => $userId,
            'email' => $userEmail,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'message' => $data['message'],
        ];

        return $this->contactRepository->createContact($contactData);
    }
}
