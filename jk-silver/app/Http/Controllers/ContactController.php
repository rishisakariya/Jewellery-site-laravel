<?php

namespace App\Http\Controllers;

use App\Http\Requests\Contact\StoreContactRequest;
use App\Services\ContactService;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }
    public function store(StoreContactRequest $request)
    {
        $this->contactService->createContact(
            auth()->id(),
            auth()->user()->email,
            $request->validated()
        );

        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}