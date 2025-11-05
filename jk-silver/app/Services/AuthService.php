<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Repositories\ProductRepository;
use App\Repositories\WishlistRepository;
use App\Repositories\CartRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    protected UserRepository $userRepository;
    protected ProductRepository $productRepository;
    protected WishlistRepository $wishlistRepository;
    protected CartRepository $cartRepository;

    public function __construct(
        UserRepository $userRepository,
        ProductRepository $productRepository,
        WishlistRepository $wishlistRepository,
        CartRepository $cartRepository
    ) {
        $this->userRepository = $userRepository;
        $this->productRepository = $productRepository;
        $this->wishlistRepository = $wishlistRepository;
        $this->cartRepository = $cartRepository;
    }

    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        /** @var User $user */
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'is_active' => true,
        ]);

        Auth::login($user);

        return $user;
    }

    /**
     * Attempt to log in a user
     * Returns: 'success', 'inactive', or 'failed'
     */
    public function login(array $credentials, bool $remember = false): string
    {
        if (Auth::attempt($credentials, $remember)) {
            if (!auth()->user()->is_active) {
                Auth::logout();
                return 'inactive';
            }
            return 'success';
        }

        return 'failed';
    }

    /**
     * Log out a user
     */
    public function logout(): void
    {
        Auth::logout();
    }

    /**
     * Handle post-login actions (wishlist, cart)
     */
    public function handlePostLoginActions(?string $wishlistSlug = null, ?string $cartSlug = null): array
    {
        $messages = [];

        // Handle wishlist addition
        if ($wishlistSlug) {
            $product = $this->productRepository->findBySlug($wishlistSlug);
            
            if ($product) {
                $existingWishlist = $this->wishlistRepository->findByUserAndProduct(
                    auth()->id(),
                    $product->id
                );
                
                if (!$existingWishlist) {
                    $this->wishlistRepository->create([
                        'user_id' => auth()->id(),
                        'product_id' => $product->id,
                    ]);
                    $messages[] = ['type' => 'success', 'message' => 'Welcome back! Product added to your wishlist.'];
                } else {
                    $messages[] = ['type' => 'success', 'message' => 'Welcome back, ' . auth()->user()->name . '!'];
                }
            }
        }

        // Handle cart addition
        if ($cartSlug) {
            $product = $this->productRepository->findBySlug($cartSlug);
            
            if ($product && $product->stock > 0) {
                $existingCart = $this->cartRepository->findByUserAndProduct(
                    auth()->id(),
                    $product->id
                );
                
                if (!$existingCart) {
                    $price = $product->sale_price ?? $product->price;
                    $this->cartRepository->create([
                        'user_id' => auth()->id(),
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'price' => $price,
                        'total' => $price * 1,
                    ]);
                    $messages[] = ['type' => 'success', 'message' => 'Welcome back! Product added to your cart.'];
                } else {
                    $messages[] = ['type' => 'success', 'message' => 'Welcome back, ' . auth()->user()->name . '!'];
                }
            } elseif ($product && $product->stock <= 0) {
                $messages[] = ['type' => 'error', 'message' => 'This product is currently out of stock.'];
            }
        }

        // Default welcome message if no specific actions
        if (empty($messages)) {
            $messages[] = ['type' => 'success', 'message' => 'Welcome back, ' . auth()->user()->name . '!'];
        }

        return $messages;
    }

    /**
     * Get redirect URL after login
     */
    public function getRedirectUrl(?string $redirectPath = null): string
    {
        if ($redirectPath) {
            return url($redirectPath);
        }

        return auth()->user()->isAdmin() ? route('admin.dashboard') : route('home');
    }
}
