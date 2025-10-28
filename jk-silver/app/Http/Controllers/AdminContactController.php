<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    /**
     * Display a listing of contact submissions.
     */
    public function index()
    {
        $contacts = Contact::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * Display the specified contact submission.
     */
    public function show(Contact $contact)
    {
        $contact->load('user');
        return view('admin.contacts.show', compact('contact'));
    }
}
