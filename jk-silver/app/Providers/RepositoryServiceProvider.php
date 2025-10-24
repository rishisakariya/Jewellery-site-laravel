<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Repositories
use App\Repositories\UserRepository;
use App\Repositories\ProductRepository;
use App\Repositories\CartRepository;
use App\Repositories\WishlistRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\BannerRepository;

// Models
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Category;
use App\Models\Banner;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind Repositories
        $this->app->singleton(UserRepository::class, function ($app) {
            return new UserRepository(new User());
        });

        $this->app->singleton(ProductRepository::class, function ($app) {
            return new ProductRepository(new Product());
        });

        $this->app->singleton(CartRepository::class, function ($app) {
            return new CartRepository(new Cart());
        });

        $this->app->singleton(WishlistRepository::class, function ($app) {
            return new WishlistRepository(new Wishlist());
        });

        $this->app->singleton(CategoryRepository::class, function ($app) {
            return new CategoryRepository(new Category());
        });

        $this->app->singleton(BannerRepository::class, function ($app) {
            return new BannerRepository(new Banner());
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
