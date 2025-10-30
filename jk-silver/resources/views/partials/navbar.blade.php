<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: #0b0d12;">
    <div class="container px-3 px-lg-0 d-flex justify-content-between align-items-center flex-nowrap">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"
            style="font-size: 1.5rem; letter-spacing: 1px; white-space: nowrap;">
            <i class="fas fa-gem me-2" style="color: #ffffff;"></i> JK Silver
        </a>

        <!-- Mobile Icons and Toggle -->
        <div class="d-flex d-lg-none align-items-center flex-nowrap">
            <!-- Search Icon -->
            <button class="text-white me-3 px-0 position-relative bg-transparent border-0" type="button" id="mobileSearchToggle" style="font-size: 1.1rem;">
                <i class="fas fa-search"></i>
            </button>
            <!-- Cart Icon -->
            @auth
                <a class="text-white me-3 position-relative px-4" href="{{ route('cart.index') }}" style="font-size: 1.1rem;">
                    <i class="fas fa-shopping-cart"></i>
                    @php
                        $cartCount = app(\App\Repositories\CartRepository::class)->getCartCount(auth()->id());
                    @endphp
                    @if ($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.55rem; padding: 0.15rem 0.3rem;">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            @else
                <a class="text-white me-3 position-relative px-4" href="{{ route('login', ['redirect' => '/cart']) }}" style="font-size: 1.1rem;">
                    <i class="fas fa-shopping-cart"></i>
                </a>
            @endauth


            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggler" type="button" id="mobileMenuToggle">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

        <!-- Mobile Sidebar Menu -->
        <div class="mobile-sidebar" id="mobileSidebar">
            <div class="mobile-sidebar-header">
                <div class="mobile-sidebar-brand">JK Silver</div>
                <button type="button" class="mobile-close-btn" id="mobileMenuClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Mobile Search Form -->
            <div style="padding: 1rem 1.25rem; border-bottom: 1px solid #1f2430;">
                <form action="{{ route('products.search') }}" method="GET" style="position: relative;">
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #8b92a8; z-index: 10; pointer-events: none; font-size: 0.9rem;"></i>
                        <input type="text" 
                               name="q" 
                               placeholder="Search products..." 
                               value="{{ request('q') }}" 
                               style="width: 100%; 
                                      padding: 0.6rem 3.5rem 0.6rem 2.8rem; 
                                      background: rgba(26, 29, 37, 0.6); 
                                      border: 1.5px solid #3a3f4d; 
                                      border-radius: 25px; 
                                      color: #fff; 
                                      font-size: 0.95rem;
                                      transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='#01ffd5'; this.style.background='rgba(26, 29, 37, 0.9)'; this.style.boxShadow='0 0 0 3px rgba(1, 255, 213, 0.1)';"
                               onblur="this.style.borderColor='#3a3f4d'; this.style.background='rgba(26, 29, 37, 0.6)'; this.style.boxShadow='none';">
                        <button type="submit" 
                                style="position: absolute; 
                                       right: 4px; 
                                       top: 50%; 
                                       transform: translateY(-50%); 
                                       background: linear-gradient(135deg, #01ffd5 0%, #00c9a7 100%); 
                                       border: none; 
                                       border-radius: 20px; 
                                       padding: 0.45rem 1rem;
                                       color: #0b0d12;
                                       font-weight: 600;
                                       font-size: 0.85rem;
                                       transition: all 0.3s ease;"
                                onmouseover="this.style.transform='translateY(-50%) scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(1, 255, 213, 0.4)';"
                                onmouseout="this.style.transform='translateY(-50%) scale(1)'; this.style.boxShadow='none';">
                            <i class="fas fa-search" style="font-size: 0.85rem;"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <nav class="mobile-nav">
                <a href="{{ route('home') }}"
                    class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-home me-2"></i> Home
                </a>
                <a href="{{ route('products.index') }}"
                    class="mobile-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="fas fa-box me-2"></i> All Products
                </a>
                <a href="{{ route('categories.index') }}"
                    class="mobile-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags me-2"></i> Categories
                </a>
                <a href="{{ route('about') }}"
                    class="mobile-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                    <i class="fas fa-info-circle me-2"></i> About
                </a>
                <a href="{{ route('contact') }}"
                    class="mobile-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <i class="fas fa-envelope me-2"></i> Contact
                </a>
                
                <!-- Wishlist Link -->
                @auth
                    <a href="{{ route('wishlist.index') }}"
                        class="mobile-nav-link {{ request()->routeIs('wishlist.*') ? 'active' : '' }}"
                        style="display: flex; align-items: center; justify-content: space-between;">
                        <span>
                            <i class="fas fa-heart me-2"></i> Wishlist
                        </span>
                        @php
                            $wishlistCount = app(\App\Repositories\WishlistRepository::class)->getWishlistCount(auth()->id());
                        @endphp
                        @if ($wishlistCount > 0)
                            <span class="badge bg-danger" style="font-size: 0.7rem; padding: 0.25rem 0.5rem; min-width: 24px; text-align: center;">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('orders.index') }}"
                        class="mobile-nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-bag me-2"></i> My Orders
                    </a>
                @else
                    <a href="{{ route('login', ['redirect' => '/wishlist']) }}"
                        class="mobile-nav-link">
                        <i class="fas fa-heart me-2"></i> Wishlist
                    </a>
                @endauth

                <!-- Auth Section -->
                @auth
                    <div class="mobile-user-info">
                        <div class="mobile-user-name">{{ auth()->user()->name }}</div>
                        <div class="mobile-user-email text-muted">{{ auth()->user()->email }}</div>
                    </div>
                    <form method="post" action="{{ route('logout') }}" class="mobile-logout-form">
                        @csrf
                        <button type="button" class="mobile-nav-link logout-btn"
                            style="padding: 1rem 1.25rem; margin: 1rem 0; border-top: 1px solid #1f2430; border-bottom: 1px solid #1f2430; background-color: #0b0d12; border-left: none; border-right: none; width: 100%; text-align: left;">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mobile-nav-link"
                        style="padding: 1rem 1.25rem; margin: 1rem 0; border-top: 1px solid #1f2430; border-bottom: 1px solid #1f2430;">
                        <i class="fas fa-user me-2"></i>Register / Login
                    </a>
                @endauth


            </nav>
        </div>

        <!-- Desktop Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        Home
                    </a>
                </li>
            
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('products.*') ? 'active' : '' }}"
                        href="{{ route('products.index') }}">
                        Products
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                        href="{{ route('categories.index') }}">
                        Categories
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('about') ? 'active' : '' }}"
                        href="{{ route('about') }}">
                        About
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link px-3 py-2 {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>
            </ul>
            
            <!-- Search Form -->
            <form action="{{ route('products.search') }}" method="GET" class="d-flex align-items-center me-3 mb-0" style="position: relative;">
                <div class="search-wrapper" style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #8b92a8; z-index: 10; pointer-events: none;"></i>
                    <input type="text" 
                           name="q" 
                           class="search-input" 
                           placeholder="Search products..." 
                           value="{{ request('q') }}" 
                           style="padding: 0.5rem 2.8rem 0.5rem 2.5rem; 
                                  background: rgba(26, 29, 37, 0.6); 
                                  border: 1.5px solid #3a3f4d; 
                                  border-radius: 25px; 
                                  color: #fff; 
                                  font-size: 0.9rem;
                                  transition: all 0.3s ease;"
                           onfocus="this.style.borderColor='#01ffd5'; this.style.background='rgba(26, 29, 37, 0.9)'; this.style.boxShadow='0 0 0 3px rgba(1, 255, 213, 0.1)'; this.classList.add('focused');"
                           onblur="this.style.borderColor='#3a3f4d'; this.style.background='rgba(26, 29, 37, 0.6)'; this.style.boxShadow='none'; this.classList.remove('focused');">
                    <button type="submit" 
                            class="btn btn-sm" 
                            style="position: absolute; 
                                   right: 4px; 
                                   top: 50%; 
                                   transform: translateY(-50%); 
                                   background: linear-gradient(135deg, #01ffd5 0%, #00c9a7 100%); 
                                   border: none; 
                                   border-radius: 20px; 
                                   padding: 0.35rem 0.9rem;
                                   color: #0b0d12;
                                   font-weight: 600;
                                   transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-50%) scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(1, 255, 213, 0.4)';"
                            onmouseout="this.style.transform='translateY(-50%) scale(1)'; this.style.boxShadow='none';">
                        <i class="fas fa-search" style="font-size: 0.85rem;"></i>
                    </button>
                </div>
            </form>
            
            <ul class="navbar-nav me-auto">
                <li class="nav-item ms-2">
                    @auth
                        <a class="nav-link py-2 {{ request()->routeIs('wishlist.*') ? 'active' : '' }}"
                            href="{{ route('wishlist.index') }}">
                            <div class="position-relative">
                                <i class="fas fa-heart me-1"></i>
                                @php
                                    $wishlistCount = app(\App\Repositories\WishlistRepository::class)->getWishlistCount(auth()->id());
                                @endphp
                                @if ($wishlistCount > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger"
                                        style="width: 7px; height: 7px; padding: 0; border: 1px solid #0b0d12;">
                                    </span>
                                @endif
                            </div>
                        </a>
                    @else
                        <a class="nav-link py-2" href="{{ route('login', ['redirect' => '/wishlist']) }}">
                            <div class="position-relative">
                                <i class="fas fa-heart me-1"></i>
                            </div>
                        </a>
                    @endauth
                </li>
                @auth
                <li class="nav-item ms-2">
                    <a class="nav-link py-2 {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                        href="{{ route('orders.index') }}">
                        <i class="fas fa-shopping-bag me-1"></i>
                    </a>
                </li>
                @endauth
                <li class="nav-item ms-2" style="padding-right: 1rem;">
                    @auth
                        <a class="nav-link py-2 {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                            href="{{ route('cart.index') }}">
                            <div class="position-relative">
                                <i class="fas fa-shopping-cart me-1"></i>
                                @php
                                    $cartCount = app(\App\Repositories\CartRepository::class)->getCartCount(auth()->id());
                                @endphp
                                @if ($cartCount > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                        style="font-size: 0.55rem; padding: 0.15rem 0.3rem;">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    @else
                        <a class="nav-link py-2" href="{{ route('login', ['redirect' => '/cart']) }}">
                            <div class="position-relative">
                                <i class="fas fa-shopping-cart me-1"></i>
                            </div>
                        </a>
                    @endauth
                </li>
                <!-- Auth Buttons -->
              <li class="nav-item ms-2">
                @auth
                    <form method="post" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="button" class="btn btn-outline-dark px-4 py-2 logout-btn"
                            style="border-width: 1.5px; transition: all 0.3s ease;">
                            <i class="fas fa-sign-out-alt me-2"></i>
                        </button>
                    </form>
                @else
                    <a class="btn btn-outline-dark px-4 py-2" href="{{ route('login') }}"
                        style="min-width: 140px; text-align: center; border-width: 1.5px;">
                        <i class="fas fa-user me-2"></i> Login
                    </a>
                @endauth
                </li>
            </ul>
        </div>
    </div>
    </div>
</nav>
