<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JK Silver</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plq7G5tGm0rU+1SPhVotteLpBERwTkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/css/site.css">
    <style>
        /* Alert Styles */
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            max-width: 400px;
            z-index: 9999;
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideIn 0.3s ease-out;
        }

        .alert-success {
            background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
            color: #000000;
        }

        .alert-error,
        .alert-danger {
            background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            color: #ffffff;
        }

        .alert-warning {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            color: #000000;
        }

        .alert-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: #000000;
        }

        @media (max-width: 768px) {

            /* Only apply to Blade component alerts, not JS alerts */
            .alert:not(.js-alert-mobile) {
                left: 10px !important;
                right: 10px !important;
                max-width: calc(100% - 20px) !important;
                margin: 10px !important;
                padding: 0.75rem 1rem !important;
                top: 20px !important;
            }
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-icon:hover {
            background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(1, 255, 213, 0.2);
        }

        .btn-outline-dark:hover {
            background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
            /* border-color: transparent; */
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(1, 255, 213, 0.2);
            color: black !important;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            margin-right: 2rem;
            /* font-size: 1rem; */
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-1px);
            text-shadow: 0 2px 10px rgba(1, 255, 213, 0.3);
        }

        .navbar {
            padding: 0.8rem 1rem;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .navbar-nav .nav-link.active {
            color: #02f5cdb0 !important;
            font-weight: 700;
        }

        .hero {
            background: #111827;
            color: #fff;
            padding: 3rem 0;
        }

        .hero .lead {
            color: #d1d5db;
        }

        .card-img-top {
            object-fit: cover;
            height: 200px;
        }

        .muted {
            color: #6b7280;
        }

        /* Wider container with reduced side spacing */
        .site-container {
            max-width: 1600px;
            margin: 0 auto;
            padding-left: 15px;
            padding-right: 15px;
            width: 100%;
        }

        /* Navbar container adjustments */
        .navbar {
            background: #0b0d12;
        }

        @media (min-width: 992px) {
            .navbar>.container {
                max-width: 80%;
                padding-right: 15px;
                padding-left: 15px;
            }

            .navbar-collapse {
                display: flex;
                justify-content: space-between;
                font-size: 1.1rem;
            }
        }

        /* Hide navbar on auth pages */
        body.auth-page {
            padding-top: 0 !important;
        }

        /* Mobile Menu Styles */
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-menu-overlay.show {
            display: block;
            opacity: 1;
        }

        .mobile-sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100%;
            background: #0b0d12;
            z-index: 1050;
            transition: transform 0.3s ease-in-out;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
            will-change: transform;
            backface-visibility: hidden;
        }

        .mobile-sidebar.show {
            transform: translateX(280px);
        }

        .mobile-sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #1f2430;
        }

        .mobile-sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
        }

        .mobile-close-btn {
            background: none;
            border: none;
            color: #cbd5e1;
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
        }

        .mobile-close-btn:hover {
            color: #fff;
        }

        .mobile-nav {
            padding: 1rem 0;
        }


        /* Mobile navigation links */
        .mobile-nav-link {
            display: flex;
            align-items: center;
            padding: 0.80rem 1.25rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
            font-size: 1.1rem;
        }

        .mobile-nav-link:hover {
            background: #111318;
            color: #fff;
        }

        /* Active state for mobile */
        .mobile-nav-link.active {
            /* color:  #01ffd5; */
            background: #111318;
        }

        /* Active state for desktop */
        .navbar-nav .nav-link {
            position: relative;
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
        }

        /* .navbar-nav .nav-link.active {
            color: #37d4cc;
            background: transparent;
        } */

        /* Underline effect for active state - Desktop only */
        .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50%;
            height: 2px;
            background-color: #01ffd5;
            transition: all 0.3s ease;
        }

        /* Mobile active state with bottom border */
        @media (max-width: 991.98px) {
            .mobile-nav-link.active {
                border-bottom: 2px solid #01ffd5;
                margin-bottom: -2px;
            }

            /* Remove the ::after pseudo-element for mobile */
            .mobile-nav-link.active::after {
                display: none;
            }
        }

        /* Remove hover effect that shows underline */
        .navbar-nav .nav-link:hover::after {
            display: none;
        }

        .mobile-nav-link i {
            width: 24px;
            text-align: center;
        }

        .mobile-user-info {
            padding: 1rem 1.25rem;
            margin: 1rem 0;
            border-top: 1px solid #1f2430;
            border-bottom: 1px solid #1f2430;
        }

        .mobile-user-name {
            color: #fff;
            font-weight: 500;
        }

        .mobile-logout-form {
            padding: 0 1.25rem;
        }

        /* .mobile-logout-btn {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 0.75rem 1rem;
            background: #1f2937;
            border: 1px solid #374151;
            color: #fff;
            border-radius: 0.375rem;
            text-align: left;
            transition: all 0.2s ease;
        }

        .mobile-logout-btn:hover {
            background: #1f2937;
            border-color: #4b5563;
        } */

        @media (min-width: 992px) {

            .mobile-sidebar,
            .mobile-menu-overlay {
                display: none !important;
            }
        }

        .grid-slider-marquee {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
        }

        .marquee-content {
            display: flex;
            gap: 20px;
        }

        .slider-scroll-img {
            animation: scroll-left 20s linear infinite;
        }

        .slider-scroll-img-reverse {
            animation: scroll-right 20s linear infinite;
        }

        @keyframes scroll-left {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        @keyframes scroll-right {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        img {
            height: 60px;
            width: auto;
        }
    </style>
</head>

<body class="{{ in_array(request()->route()->getName(), ['login', 'register']) ? 'auth-page' : '' }}">
    @if (!in_array(request()->route()->getName(), ['login', 'register']))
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
                        @auth
                            <li class="nav-item mx-2">
                                <a class="nav-link px-3 py-2 {{ request()->routeIs('home') ? 'active' : '' }}"
                                    href="{{ route('home') }}">
                                    <i class="fas fa-home me-1"></i> Home
                                </a>
                            </li>
                        @endauth
                        @guest
                            <li class="nav-item mx-2">
                                <a class="nav-link px-3 py-2 {{ request()->routeIs('home') ? 'active' : '' }}"
                                    href="{{ route('home') }}">
                                    <i class="fas fa-home me-1"></i> Home
                                </a>
                            </li>
                        @endguest
                        <li class="nav-item mx-2">
                            <a class="nav-link px-3 py-2 {{ request()->routeIs('products.*') ? 'active' : '' }}"
                                href="{{ route('products.index') }}">
                                All Products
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
                        <li class="nav-item mx-2">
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
                        </li>
                        <li class="nav-item mx-2">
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
                        </li>
                    </ul>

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
                            <i class="fas fa-user me-2"></i> Login / Register
                        </a>
                    @endauth
                </div>
            </div>
            </div>
        </nav>
    @endif

    <main class="site-container py-3">
        @if (session('status'))
            @php
                // Convert old status messages to the new alert system
                session()->flash('info', session('status'));
            @endphp
        @endif
        @yield('content')
    </main>

    <!-- Alert Components -->
    <x-alert type="success" position="right-4" />
    <x-alert type="error" position="right-4" />
    <x-alert type="warning" position="right-4" />
    <x-alert type="info" position="right-4" />

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Alert JS for mobile-responsive alerts -->
    <script src="{{ asset('js/alert.js') }}?v={{ time() }}"></script>

    <!-- Delete Confirmation Script -->
    <script>
        // Delete confirmation
        window.confirmDelete = function(formId, title = 'Are you sure?', text = 'This action cannot be undone!') {
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenuClose = document.getElementById('mobileMenuClose');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileOverlay = document.getElementById('mobileMenuOverlay');

            // Check if mobile menu elements exist (they won't exist on auth pages)
            if (!mobileMenuToggle || !mobileMenuClose || !mobileSidebar || !mobileOverlay) {
                return; // Exit early if elements don't exist
            }

            function openMobileMenu() {
                mobileSidebar.classList.add('show');
                mobileOverlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileMenu() {
                mobileSidebar.classList.remove('show');
                mobileOverlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            mobileMenuToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                openMobileMenu();
            });

            mobileMenuClose.addEventListener('click', closeMobileMenu);
            mobileOverlay.addEventListener('click', closeMobileMenu);

            // Handle navigation links with smooth menu close
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    // Only prevent default if it's not a hash link
                    if (!this.getAttribute('href').startsWith('#')) {
                        e.preventDefault();
                        // Add a small delay to allow the menu to close smoothly
                        closeMobileMenu();
                        // Navigate after the menu has closed
                        setTimeout(() => {
                            window.location.href = this.href;
                        }, 300); // Match this with your CSS transition time
                    } else {
                        closeMobileMenu();
                    }
                });
            });

            // Close menu when pressing Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileSidebar.classList.contains('show')) {
                    closeMobileMenu();
                }
            });
        });
    </script>

    <!-- Logout Confirmation Script -->
    <script>
        $(document).ready(function() {
            // Handle logout with confirmation
            $(document).on('click', '.logout-btn', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You are about to log out of your account.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#1f2937',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, log me out',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    <script>
        document.querySelectorAll('.marquee-content').forEach((el) => {
            const clone = el.cloneNode(true);
            el.parentElement.appendChild(clone);
        });
    </script>

    @if (!in_array(request()->route()->getName(), ['login', 'register']))
        @include('layouts.footer')
    @endif

    @stack('scripts')
</body>

</html>
