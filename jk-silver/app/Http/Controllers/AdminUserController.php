<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index(): View
    {
        $filters = [
            'search' => request('search'),
            'role' => request('role'),
            'status' => request('status')
        ];

        $users = $this->userService->getFilteredUsers($filters, 15);
        
        // Pass current filter values to view for form repopulation
        return view('admin.users.index', [
            'users' => $users,
            'filters' => $filters
        ]);
    }


    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->userService->updateUser($user, $request->validated());
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function activate(User $user): RedirectResponse
    {
        $this->userService->activateUser($user);
        return back()->with('success', 'User activated successfully');
    }

    public function deactivate(User $user): RedirectResponse
    {
        $this->userService->deactivateUser($user);
        return back()->with('success', 'User deactivated successfully');
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

        public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->createUser($request->validated());
        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function trashed(): View
    {
        $users = $this->userService->getTrashedUsers(15);
        return view('admin.users.trashed', compact('users'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->userService->deleteUser($user);
        return redirect()->route('admin.users.index')->with('success', 'User moved to trash');
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $restored = $this->userService->restoreUser($id);
            
            if ($restored) {
                return redirect()
                    ->route('admin.users.trashed')
                    ->with('success', 'User restored successfully!');
            }
            
            return redirect()
                ->back()
                ->with('error', 'User not found.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error restoring user: ' . $e->getMessage());
        }
    }
}


