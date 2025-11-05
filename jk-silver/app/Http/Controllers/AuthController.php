<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        try {
            $user = $this->authService->register($request->validated());
            
            return redirect()
                ->route($user->isAdmin() ? 'admin.dashboard' : 'home')
                ->with('success', 'Registration successful! Welcome to ' . config('app.name'));
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }

    public function showLogin(Request $request): View
    {
        // Store the redirect URL in session if provided
        if ($request->has('redirect')) {
            $redirectPath = $request->input('redirect');
            session(['url.intended' => url($redirectPath)]);
            
            // Set appropriate message based on action parameters
            if ($request->has('wishlist_add')) {
                session()->flash('info', 'Please login to add items to your wishlist');
            } elseif ($request->has('cart_add')) {
                session()->flash('info', 'Please login to add items to your cart');
            } elseif (str_contains($redirectPath, 'cart')) {
                session()->flash('info', 'Please login to view your cart');
            } elseif (str_contains($redirectPath, 'wishlist')) {
                session()->flash('info', 'Please login to view your wishlist');
            } else {
                session()->flash('info', 'Please login to continue');
            }
        }
        
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        try {
            $credentials = $request->only(['email', 'password']);
            $remember = $request->boolean('remember');

            $loginResult = $this->authService->login($credentials, $remember);
            
            if ($loginResult === 'success') {
                $request->session()->regenerate();
                
                // Mark password reset as complete (is_active = 1) if user just reset password
                $user = auth()->user();
                $latestReset = $user->passwordReset()->inactive()->latest()->first();
                if ($latestReset && $latestReset->created_at->greaterThan(now()->subHours(24))) {
                    $latestReset->update(['is_active' => 1]);
                }
                
                // Handle post-login actions (wishlist/cart)
                $messages = $this->authService->handlePostLoginActions(
                    $request->input('wishlist_add'),
                    $request->input('cart_add')
                );
                
                // Get redirect URL
                $target = $this->authService->getRedirectUrl($request->input('redirect'));
                
                $redirect = redirect()->intended($target);
                
                // Flash the first message
                if (!empty($messages)) {
                    $redirect->with($messages[0]['type'], $messages[0]['message']);
                }
                
                return $redirect;
            }

            // Handle failed login based on reason
            $errorMessage = $loginResult === 'inactive' 
                ? 'Your account is inactive. Please contact support.' 
                : 'Incorrect email or password. Please try again.';

            return back()
                ->withInput()
                ->with('error', $errorMessage);
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Login failed: ' . $e->getMessage());
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        try {
            $this->authService->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()
                ->route('home')
                ->with('success', 'You have been logged out successfully.');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('home')
                ->with('error', 'There was an error logging out. Please try again.');
        }
    }
}


