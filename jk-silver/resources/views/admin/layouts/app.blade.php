<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin • JK Silver</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/site.css">
    <!-- Alpine.js for alert animations -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Include the main alert component styles -->
    @stack('styles')
    <style>
        :root {
            --sidebar-width: 240px;
            --topbar-height: 56px;
            --admin-border-color: #1f2430;
        }

        body {
         
            overflow-x: hidden;
        }

        /* Remove global navbar spacing on admin pages */
        body.admin-page {
            padding-top: 0 !important;
            color: #ffffff; /* ensure default text is white in admin */
            font-size: 1.125rem; /* larger base font for admin */
            line-height: 1.6;
        }

        /* Force white text for common elements within admin pages */
        body.admin-page .text-dark,
        body.admin-page .card,
        body.admin-page .admin-topbar,
        body.admin-page .nav-link,
        body.admin-page label,
        body.admin-page .form-label,
        body.admin-page .form-text,
        body.admin-page table,
        body.admin-page table th,
        body.admin-page table td,
        body.admin-page {
            color: #ffffff !important;
        }

        /* Slightly brighter muted text on dark bg for admin */
        body.admin-page .text-muted {
            color: #cbd5e1 !important;
        }

        /* Inputs placeholders on admin */
        body.admin-page .form-control::placeholder {
            color: #cbd5e1;
        }

        /* Theme-consistent borders within admin */
        body.admin-page .card { border-color: var(--admin-border-color); }
        body.admin-page .table th,
        body.admin-page .table td { border-color: var(--admin-border-color); }
        body.admin-page .alert { border-color: var(--admin-border-color); }
        body.admin-page .breadcrumb { border-color: var(--admin-border-color); }
        body.admin-page .page-link { border-color: var(--admin-border-color); }
        body.admin-page .form-control { border-color: var(--admin-border-color); }

        /* Admin typography sizing */
        body.admin-page .admin-topbar { font-size: 1.05rem; }
        body.admin-page .admin-topbar .text-muted { color: #ffffff !important; }
        body.admin-page .admin-sidebar .nav-link { font-size: 1.1rem; }
        body.admin-page h1, body.admin-page .h1 { font-size: 2.25rem; color: #ffffff; }
        body.admin-page h2, body.admin-page .h2 { font-size: 1.75rem; color: #ffffff; }
        body.admin-page h3, body.admin-page .h3 { font-size: 1.4rem; color: #ffffff; }
        body.admin-page h4, body.admin-page .h4 { font-size: 1.2rem; color: #ffffff; }
        body.admin-page .lead { font-size: 1.125rem; color: #ffffff; }

        /* Tables and forms */
        body.admin-page table th, body.admin-page table td { font-size: 1.05rem; }
        body.admin-page label, body.admin-page .form-label { font-size: 1.05rem; }
        body.admin-page .form-control { font-size: 1.05rem; padding: .7rem .85rem; }

        /* Buttons with consistent hover effect */
        body.admin-page .btn {
            font-size: 1.05rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        body.admin-page .btn:hover {
            background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(1, 255, 213, 0.2);
            color: #000000 !important;
            border-color: transparent;
        }
        
        /* Specific button types */
        body.admin-page .btn-primary {
            background-color: #000000;
            border-color: #000000;
        }
        
        body.admin-page .btn-outline-primary {
            color: #000000;
            border-color: #000000;
            background-color: transparent;
        }
        
        body.admin-page .btn-outline-primary:hover {
            background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
            color: #000000 !important;
            border-color: transparent;
        }
        
        body.admin-page .btn-danger:hover {
            background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            color: #ffffff !important;
            border-color: transparent;
        }
        
        /* Small buttons */
        body.admin-page .btn-sm { 
            font-size: 1rem; 
            padding: .4rem .7rem;
        }
        
        /* Close button in alerts */
        body.admin-page .alert .close {
            color: #000000;
            opacity: 0.8;
            text-shadow: none;
            transition: all 0.3s ease;
        }
        
        body.admin-page .alert .close:hover {
            color: #000000;
            opacity: 1;
            transform: scale(1.1);
        }
        
        /* Alert styles are now handled by the main alert component */

        .admin-wrapper {
            display: flex;
            padding-left: var(--sidebar-width);
            transition: padding-left 0.3s ease-in-out;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: #0b0d12;
            border-right: 1px solid #1f2430;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transition: transform 0.3s ease-in-out;
        }

        .admin-sidebar .brand {
            padding: 0 1.25rem;
            font-weight: 700;
            color: #fff;
            border-bottom: 1px solid #1f2430;
            height: var(--topbar-height);
            display: flex;
            align-items: center;
        }

        .admin-sidebar .nav {
            padding: 1rem 0;
        }

        .admin-sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.75rem 1.25rem;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: #111318;
            color: #fff;
        }

        .admin-sidebar .nav-link i {
            margin-right: 0.75rem;
        }

        /* Content Area */
        .admin-content {
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            /* background: #fff; */
            border-bottom: 1px solid var(--admin-border-color);
            padding: 0 1.5rem;
            height: var(--topbar-height);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .admin-topbar .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #333;
            display: none; /* Hidden on desktop */
        }

        .admin-main {
            padding: 1.5rem;
            flex-grow: 1;
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* Responsive Styles */
        @media (max-width: 991.98px) {
            .admin-wrapper {
                padding-left: 0;
            }

            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-topbar .sidebar-toggle {
                display: block;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        /* Pagination Styles - Dark theme with admin cyan accent */
        .pagination {
            margin: 1.5rem 0;
            gap: 0.25rem;
        }

        .page-link {
            color: #e5e7eb;
            background: #0b0d12;
            border: 1px solid #1f2430;
            padding: 0.4rem 0.8rem;
            margin: 0;
            min-width: 36px;
            text-align: center;
            transition: all 0.2s;
            border-radius: 0.4rem;
            font-size: 1.25rem;
        }

        .page-link:hover {
            background-color: rgba(1, 255, 213, 0.1);
            border-color: #01ffd5;
            color: #01ffd5;
            transform: translateY(-1px);
        }

        .page-item.active .page-link {
            background: #111827;
            border-color: #111827;
            color: #fff;
        }

        .page-item.disabled .page-link {
            color: #6b7280;
            background: #0b0d12;
            border-color: #1f2430;
            pointer-events: none;
            opacity: 0.6;
        }

        @media (max-width: 576px) {
            .page-link {
                padding: 0.3rem 0.6rem;
                min-width: 32px;
                font-size: 1.1rem;
            }

            /* Show only first, last, current, and adjacent pages on mobile */
            .page-item:not(:first-child):not(:last-child):not(.active):not(.active + li):not(.active + li + li):not(li + .active) {
                display: none;
            }
        }
        
        /* Dark theme form controls */
        .card-body .form-select,
        .card-body .form-control,
        .card-body input.form-control,
        .card-body textarea.form-control {
            background-color: #1f2937;
            border: 1px solid #374151;
            color: #e5e7eb;
            border-radius: 10px;
        }
        
        .card-body .form-select:focus,
        .card-body .form-control:focus,
        .card-body input.form-control:focus,
        .card-body textarea.form-control:focus {
            background-color: #1f2937;
            border-color: #60a5fa;
            color: #e5e7eb;
            box-shadow: 0 0 0 0.25rem rgba(96, 165, 250, 0.25);
        }
        
        /* Form Controls */
        .form-control, .form-select {
            height: calc(2.5rem + 2px);
            padding: 0.5rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            width: 100%; /* Ensure full width of parent container */
            max-width: 100%; /* Prevent overflow */
            box-sizing: border-box; /* Include padding in width calculation */
        }
        
        /* Ensure select dropdowns have proper styling */
        .form-select {
            background-color: #1f2937;
            color: #e5e7eb;
            border: 1px solid #4b5563;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%239ca3af' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            cursor: pointer; /* Show pointer cursor on hover */
        }
        
        /* Ensure form groups have consistent spacing */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        /* Make sure form controls in cards have proper spacing */
        .card .form-control,
        .card .form-select {
            margin-bottom: 0; /* Remove any bottom margin that might cause uneven spacing */
        }
        
        .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
        
        .form-select option {
            background-color: #1f2937;
            color: #e5e7eb;
            padding: 0.5rem;
        }
        
        .form-select:disabled {
            background-color: #374151;
            opacity: 0.7;
        }
        
        .card-body input.form-control::placeholder,
        .card-body textarea.form-control::placeholder {
            color: #9ca3af;
        }
        
        /* Mobile card view for orders */
        .mobile-order-card {
            border: 1px solid #374151;
            border-radius: .5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #000000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        
        .mobile-order-card .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #374151;
        }
        
        .mobile-order-card .order-number {
            font-weight: 700;
            font-size: 1rem;
            color: white;
        }
        
        .mobile-order-card .order-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .mobile-order-card .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
        }
        
        .mobile-order-card .info-label {
            color: white;
            font-weight: 500;
        }
        
        .mobile-order-card .info-value {
            color: white;
            font-weight: 600;
            text-align: right;
        }
        
        .mobile-order-card .order-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid #374151;
        }
        
        /* Mobile card view for order items */
        .mobile-order-item-card {
            border: 1px solid #374151;
            border-radius: .5rem;
            background: #000000;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        
        .mobile-order-item-card .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: .5rem;
            border: 1px solid #374151;
            background: black;
        }
        
        .mobile-order-item-card .item-details {
            flex: 1;
        }
        
        .mobile-order-item-card .item-details h6 {
            color: white;
        }
        
        .mobile-order-item-card .item-label {
            color: white;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .mobile-order-item-card .item-value {
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
        }
    </style>
</head>
<body class="admin-page">

<!-- Alert Messages -->
<x-alert />

<div class="admin-wrapper">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">JK Silver Admin</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa fa-gauge"></i>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fa fa-users"></i>Users</a>
            <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}"><i class="fa fa-image"></i>Banners</a>
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="fa fa-layer-group"></i>Categories</a>
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="fa fa-ring"></i>Products</a>
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="fa fa-shopping-cart"></i>Orders</a>
            <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}"><i class="fa fa-envelope"></i>Contacts</a>
        </nav>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <section class="admin-content">
        <header class="admin-topbar" style="background-color: #0b0d12;">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
            <div class="text-muted">Welcome, {{ auth()->user()->name }}</div>
            <form method="post" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-sm btn-outline-secondary" type="submit">Logout</button>
            </form>
        </header>

        <main class="admin-main">
            <!-- Alert Components -->
            <x-alert type="success" position="right-4" />
            <x-alert type="error" position="right-4" />
            <x-alert type="warning" position="right-4" />
            <x-alert type="info" position="right-4" />
            
            @yield('content')
        </main>
    </section>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<!-- SweetAlert2 Global Functions (Shared) -->
@include('partials.sweetalert')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('adminSidebar');
        const toggleButton = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }

        toggleButton.addEventListener('click', function (e) {
            e.stopPropagation();
            if (sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                closeSidebar();
            }
        });
    });
</script>

@stack('scripts')
</body>
</html>