<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\ContactService;

class AdminContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }
    /**
     * Display a listing of contact submissions.
     */
    public function index()
    {
        $filters = [
            'search' => request('search'),
            'date_from' => request('date_from'),
            'date_to' => request('date_to')
        ];

        $contacts = $this->contactService->getFilteredContacts($filters, 15);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Display the specified contact submission.
     */
    public function show(Contact $contact)
    {
        $contactData = $this->contactService->getContact($contact->id);
        return view('admin.contacts.show', ['contact' => $contactData]);
    }
}
