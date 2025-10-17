<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: #0b0d12;">
    <div class="container px-3 px-lg-0">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"
            style="font-size: 1.5rem; letter-spacing: 1px;">
            <i class="fas fa-gem me-2" style="color: #ffffff;"></i> JK Silver
        </a>

        <!-- Mobile Menu Toggle -->
        <button class="navbar-toggler d-lg-none" type="button" id="mobileMenuToggle">
            <span class="navbar-toggler-icon"></span>
        </button>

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

                <a class="nav-link px-3 py-2 {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                    href="{{ route('cart.index') }}">
                    <div class="position-relative">
                        <i class="fas fa-shopping-cart me-1"></i>
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                        @endphp
                        @if ($cartCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.6rem;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </div>
                </a>

                <a class="nav-link px-3 py-2 {{ request()->routeIs('wishlist.*') ? 'active' : '' }}"
                    href="{{ route('wishlist.index') }}">
                    <div class="position-relative">
                        <i class="fas fa-heart me-1"></i>
                        @php
                            $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
                        @endphp
                        @if ($wishlistCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.6rem;">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </div>
                </a>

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
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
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
            <ul class="navbar-nav ms-auto px-2">
                <li class="nav-item mx-2">
                    <a class="nav-link py-2 {{ request()->routeIs('wishlist.*') ? 'active' : '' }}"
                        href="{{ route('wishlist.index') }}">
                        <div class="position-relative">
                            <i class="fas fa-heart me-1"></i>
                            @php
                                $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
                            @endphp
                            @if ($wishlistCount > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                    style="font-size: 0.6rem;">
                                    {{ $wishlistCount }}
                                </span>
                            @endif
                        </div>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link py-2 {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                        href="{{ route('cart.index') }}">
                        <div class="position-relative">
                            <i class="fas fa-shopping-cart me-1"></i>
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                            @endphp
                            @if ($cartCount > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                    style="font-size: 0.6rem;">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </div>
                    </a>
                </li>
                <!-- Auth Buttons -->
                @auth
                    <form method="post" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="button" class="btn btn-outline-dark px-4 py-2 logout-btn"
                            style="border-width: 1.5px; transition: all 0.3s ease;">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                @else
                    <a class="btn btn-outline-dark px-4 py-2" href="{{ route('login') }}"
                        style="min-width: 140px; text-align: center; border-width: 1.5px;">
                        <i class="fas fa-user me-2"></i> Login
                    </a>
                @endauth
            </ul>
        </div>
    </div>
    </div>
</nav>
