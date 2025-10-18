<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', 'min:6'],
            ]);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'user',
                'is_active' => true, // Assuming new users are active by default
            ]);

            Auth::login($user);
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
            
            // Set appropriate message based on redirect destination
            if (str_contains($redirectPath, 'cart')) {
                session()->flash('info', 'Please login to view your cart');
            } elseif (str_contains($redirectPath, 'wishlist')) {
                session()->flash('info', 'Please login to view your wishlist');
            } elseif (str_contains($redirectPath, 'product')) {
                session()->flash('info', 'Please login to add items to your cart');
            } else {
                session()->flash('info', 'Please login to continue');
            }
        }
        
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();
                
                if (!auth()->user()->is_active) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()
                        ->withInput()
                        ->with('error', 'Your account is inactive. Please contact support.');
                }
                
                // Handle automatic wishlist addition if wishlist_add parameter exists
                if ($request->has('wishlist_add')) {
                    $productSlug = $request->input('wishlist_add');
                    $product = Product::where('slug', $productSlug)->first();
                    
                    if ($product) {
                        // Check if product is not already in wishlist
                        $existingWishlist = Wishlist::where('user_id', auth()->id())
                            ->where('product_id', $product->id)
                            ->first();
                        
                        if (!$existingWishlist) {
                            Wishlist::create([
                                'user_id' => auth()->id(),
                                'product_id' => $product->id,
                            ]);
                            session()->flash('success', 'Welcome back! Product added to your wishlist.');
                        } else {
                            session()->flash('success', 'Welcome back, ' . auth()->user()->name . '!');
                        }
                    }
                }
                
                // Handle automatic cart addition if cart_add parameter exists
                if ($request->has('cart_add')) {
                    $productSlug = $request->input('cart_add');
                    $product = Product::where('slug', $productSlug)->first();
                    
                    if ($product && $product->stock > 0) {
                        // Check if product is not already in cart
                        $existingCart = Cart::where('user_id', auth()->id())
                            ->where('product_id', $product->id)
                            ->first();
                        
                        if (!$existingCart) {
                            $price = $product->sale_price ?? $product->price;
                            Cart::create([
                                'user_id' => auth()->id(),
                                'product_id' => $product->id,
                                'quantity' => 1,
                                'price' => $price,
                                'total' => $price * 1,
                            ]);
                            session()->flash('success', 'Welcome back! Product added to your cart.');
                        } else {
                            session()->flash('success', 'Welcome back, ' . auth()->user()->name . '!');
                        }
                    } elseif ($product && $product->stock <= 0) {
                        session()->flash('error', 'This product is currently out of stock.');
                    }
                }
                
                // Determine redirect target
                $defaultTarget = auth()->user()->isAdmin() ? route('admin.dashboard') : route('home');
                
                // Check if there's a redirect parameter or intended URL
                if ($request->has('redirect')) {
                    $target = url($request->input('redirect'));
                } else {
                    $target = $defaultTarget;
                }
                
                $redirect = redirect()->intended($target);
                
                // Only add welcome message if there isn't already a success message
                if (!$request->session()->has('success')) {
                    $redirect->with('success', 'Welcome back, ' . auth()->user()->name . '!');
                }
                return $redirect;
            }

            return back()
                ->withInput()
                ->with('error', 'The provided credentials do not match our records.');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Login failed: ' . $e->getMessage());
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        try {
            $userName = auth()->user() ? auth()->user()->name : 'User';
            
            Auth::logout();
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


