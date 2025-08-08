<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Panel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <!-- FontAwesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Custom Admin Styles -->
        <style>
            .admin-sidebar {
                min-height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            }
            .admin-sidebar .nav-link {
                color: rgba(255,255,255,0.8);
                padding: 0.75rem 1.5rem;
                border-radius: 0.375rem;
                margin: 0.125rem 0.75rem;
                transition: all 0.3s ease;
            }
            .admin-sidebar .nav-link:hover {
                background-color: rgba(255,255,255,0.1);
                color: white;
                transform: translateX(5px);
            }
            .admin-sidebar .nav-link.active {
                background-color: rgba(255,255,255,0.2);
                color: white;
                font-weight: 600;
            }
            .admin-sidebar .nav-link i {
                width: 20px;
                margin-right: 0.5rem;
            }
            .admin-brand {
                color: white;
                font-weight: 700;
                font-size: 1.25rem;
                text-decoration: none;
                padding: 1rem 1.5rem;
                display: block;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            .admin-brand:hover {
                color: white;
                text-decoration: none;
            }
            .admin-content {
                background-color: #f8f9fa;
                min-height: 100vh;
            }
            .admin-header {
                background: white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                padding: 1rem 2rem;
                margin-bottom: 2rem;
            }
            .sidebar-toggle {
                display: none;
            }
            @media (max-width: 768px) {
                .admin-sidebar {
                    position: fixed;
                    left: -250px;
                    width: 250px;
                    z-index: 1000;
                    transition: left 0.3s ease;
                }
                .admin-sidebar.show {
                    left: 0;
                }
                .sidebar-toggle {
                    display: block;
                }
                .admin-content {
                    margin-left: 0;
                }
            }
        </style>
    </head>
    <body class="bg-gray-100">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <!-- Sidebar -->
                <div class="col-md-3 col-lg-2 admin-sidebar" id="adminSidebar">
                    <!-- Brand -->
                    <a href="{{ route('dashboard') }}" class="admin-brand">
                        <i class="fas fa-crown me-2"></i>
                        Admin Panel
                    </a>
                    
                    <!-- Navigation -->
                    <nav class="nav flex-column py-3">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        
                        <a class="nav-link {{ request()->is('admin/messages') ? 'active' : '' }}" href="{{ url('/admin/messages') }}">
                            <i class="fas fa-comments"></i>
                            Manage Messages
                        </a>
                        
                        <a class="nav-link {{ request()->is('admin/categories') ? 'active' : '' }}" href="{{ url('/admin/categories') }}">
                            <i class="fas fa-tags"></i>
                            Manage Categories
                        </a>
                        
                        <a class="nav-link {{ request()->is('admin/generator') ? 'active' : '' }}" href="{{ url('/admin/generator') }}">
                            <i class="fas fa-volume-up"></i>
                            Audio Generator
                        </a>
                        
                        <a class="nav-link {{ request()->is('admin/test') ? 'active' : '' }}" href="{{ url('/admin/test') }}">
                            <i class="fas fa-flask"></i>
                            Test Component
                        </a>
                        
                        <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
                        
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-cog"></i>
                            Profile Settings
                        </a>
                        
                        <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                        
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </nav>
                    
                    <!-- User Info -->
                    <div class="mt-auto p-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <div class="d-flex align-items-center text-white">
                            <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold">{{ Auth::user()->name ?? 'Admin' }}</div>
                                <small class="text-white-50">{{ Auth::user()->email ?? 'admin@example.com' }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="col-md-9 col-lg-10 admin-content">
                    <!-- Top Header -->
                    <div class="admin-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-outline-primary sidebar-toggle me-3" onclick="toggleSidebar()">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h1 class="h4 mb-0">{{ $title ?? 'Admin Panel' }}</h1>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle"></i>
                                    {{ Auth::user()->name ?? 'Admin' }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-edit me-2"></i>Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </a>
                                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Page Content -->
                    <div class="px-4 pb-4">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- Sidebar Toggle Script -->
        <script>
            function toggleSidebar() {
                const sidebar = document.getElementById('adminSidebar');
                sidebar.classList.toggle('show');
            }
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                const sidebar = document.getElementById('adminSidebar');
                const toggle = document.querySelector('.sidebar-toggle');
                
                if (window.innerWidth <= 768 && !sidebar.contains(event.target) && !toggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            });
        </script>
    </body>
</html>
