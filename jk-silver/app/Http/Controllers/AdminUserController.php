<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }


    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:user,admin'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function activate(User $user): RedirectResponse
    {
        $user->update(['is_active' => true]);
        return back()->with('success', 'User activated successfully');
    }

    public function deactivate(User $user): RedirectResponse
    {
        $user->update(['is_active' => false]);
        return back()->with('success', 'User deactivated successfully');
    }
}


