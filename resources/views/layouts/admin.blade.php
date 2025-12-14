<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - SwiftCourier')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .sidebar-link:hover {
            background-color: #4a5568;
        }
        .sidebar-link.active {
            background-color: #4a5568;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Admin Layout -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white">
            <div class="p-6">
                <h2 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-shipping-fast mr-2"></i>Admin Panel
                </h2>
                <p class="text-gray-400 text-sm mt-2">SwiftCourier Management</p>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link block py-3 px-6 hover:bg-gray-700 transition-all {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                </a>
                <a href="{{ route('admin.vendors.index') }}" 
                   class="sidebar-link block py-3 px-6 hover:bg-gray-700 transition-all {{ Request::is('admin/vendors*') ? 'active' : '' }}">
                    <i class="fas fa-truck mr-3"></i> Vendors
                </a>
                <a href="{{ route('admin.zones.index') }}" 
                   class="sidebar-link block py-3 px-6 hover:bg-gray-700 transition-all {{ Request::is('admin/zones*') ? 'active' : '' }}">
                    <i class="fas fa-globe mr-3"></i> Zones
                </a>
                <a href="{{ route('admin.rates.index') }}" 
                   class="sidebar-link block py-3 px-6 hover:bg-gray-700 transition-all {{ Request::is('admin/rates*') ? 'active' : '' }}">
                    <i class="fas fa-dollar-sign mr-3"></i> Rates
                </a>
                <a href="/" 
                   class="sidebar-link block py-3 px-6 hover:bg-gray-700 transition-all mt-6 border-t border-gray-700">
                    <i class="fas fa-home mr-3"></i> Back to Site
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Admin Dashboard')</h1>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-2">
                                <span class="text-indigo-600 font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                            <span class="text-gray-600">{{ Auth::user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-800" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                        <div class="flex">
                            <div class="py-1"><i class="fas fa-check-circle mr-3"></i></div>
                            <div>{{ session('success') }}</div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                        <div class="flex">
                            <div class="py-1"><i class="fas fa-exclamation-circle mr-3"></i></div>
                            <div>{{ session('error') }}</div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Confirmation for delete actions
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>