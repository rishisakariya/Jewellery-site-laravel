<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin • JK Silver</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="/css/site.css">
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
        body.admin-page .badge {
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

        /* Buttons: make small buttons a bit larger in admin for readability */
        body.admin-page .btn { font-size: 1.05rem; }
        body.admin-page .btn-sm { font-size: 1rem; padding: .4rem .7rem; }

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
    </style>
</head>
<body class="admin-page">

<div class="admin-wrapper">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">JK Silver Admin</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa fa-gauge"></i>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fa fa-users"></i>Users</a>
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="fa fa-ring"></i>Products</a>
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="fa fa-layer-group"></i>Categories</a>
            <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}"><i class="fa fa-image"></i>Banners</a>
        </nav>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <section class="admin-content">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
            <div class="text-muted">Welcome, {{ auth()->user()->name }}</div>
            <form method="post" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-sm btn-outline-secondary" type="submit">Logout</button>
            </form>
        </header>

        <main class="admin-main">
            @yield('content')
        </main>
    </section>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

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