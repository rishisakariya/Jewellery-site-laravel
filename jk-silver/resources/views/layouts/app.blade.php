<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JK Silver</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plq7G5tGm0rU+1SPhVotteLpBERwTkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="/css/site.css">
    <style>
        .navbar-brand { font-weight: 700; letter-spacing: .5px; }
        .hero { background:#111827; color:#fff; padding: 3rem 0; }
        .hero .lead { color: #d1d5db; }
        .card-img-top { object-fit: cover; height: 200px; }
        .muted { color:#6b7280; }
        /* Wider container with reduced side spacing */
        .site-container { max-width: 1600px; margin: 0 auto; padding-left: 30px; padding-right: 30px; }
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

        .mobile-nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .mobile-nav-link:hover,
        .mobile-nav-link.active {
            background: #111318;
            color: #fff;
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

        .mobile-logout-btn {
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
        }

        @media (min-width: 992px) {
            .mobile-sidebar,
            .mobile-menu-overlay {
                display: none !important;
            }
        }
    </style>
</head>
<body class="{{ in_array(request()->route()->getName(), ['login', 'register']) ? 'auth-page' : '' }}">
    @if(!in_array(request()->route()->getName(), ['login', 'register']))
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">JK Silver</a>
            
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
                    <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-home me-2"></i>Home
                    </a>
                    <a href="{{ route('products.index') }}" class="mobile-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-box me-2"></i>All Products
                    </a>
                    <a href="{{ route('categories.index') }}" class="mobile-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags me-2"></i>Categories
                    </a>
                    <a href="{{ route('about') }}" class="mobile-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        <i class="fas fa-info-circle me-2"></i>About
                    </a>
                    <a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                        <i class="fas fa-envelope me-2"></i>Contact
                    </a>
                    @auth
                        <div class="mobile-user-info">
                            <div class="mobile-user-name">{{ auth()->user()->name }}</div>
                            <div class="mobile-user-email text-muted">{{ auth()->user()->email }}</div>
                        </div>
                        <form method="post" action="{{ route('logout') }}" class="mobile-logout-form">
                            @csrf
                            <button type="submit" class="mobile-logout-btn">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    @endauth
                </nav>
            </div>

            <!-- Desktop Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">All Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item d-flex align-items-center mr-2"><span class="muted">Hi, {{ auth()->user()->name }}</span></li>
                        <li class="nav-item">
                            <form class="form-inline" method="post" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="button" class="btn btn-outline-secondary logout-btn">
                                    <i class="fas fa-sign-out-alt mr-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-outline-secondary mr-2" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-dark" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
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
    
    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenuClose = document.getElementById('mobileMenuClose');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileOverlay = document.getElementById('mobileMenuOverlay');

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

            // Close menu when clicking on a nav link
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', closeMobileMenu);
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
    
    @if(!in_array(request()->route()->getName(), ['login', 'register']))
        @include('layouts.footer')
    @endif
    
    @stack('scripts')
</body>
</html>
