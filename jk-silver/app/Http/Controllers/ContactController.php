<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric|digits:10',
            'message' => 'required|string',
        ]);

        // Add authenticated user's details
        $validated['user_id'] = auth()->id();
        $validated['email'] = auth()->user()->email;

        Contact::create($validated);

        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}