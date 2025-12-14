<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SwiftCourier - Fast & Reliable Shipping')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .shadow-soft {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        .shadow-medium {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .transition-all {
            transition: all 0.3s ease;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <nav class="bg-white shadow-soft sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="/" class="text-2xl font-bold text-indigo-600 flex items-center">
                    <i class="fas fa-shipping-fast mr-2"></i>SwiftCourier
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="/" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Home</a>
                    <a href="{{ route('quote.create') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Get Quote</a>
                    <a href="{{ route('tracking') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Track Shipment</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Contact Us</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">About</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-all">Login</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden py-4 border-t">
                <div class="flex flex-col space-y-4">
                    <a href="/" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Home</a>
                    <a href="{{ route('quote.create') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Get Quote</a>
                    <a href="{{ route('tracking') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Track Shipment</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Contact Us</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">About</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-indigo-600 font-medium transition-all">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-indigo-600 font-medium text-left transition-all">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-all text-center">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <div class="flex">
                <div class="py-1"><i class="fas fa-check-circle mr-3"></i></div>
                <div>{{ session('success') }}</div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <div class="flex">
                <div class="py-1"><i class="fas fa-exclamation-circle mr-3"></i></div>
                <div>{{ session('error') }}</div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">SwiftCourier</h3>
                    <p class="text-gray-300">Fast, reliable, and affordable courier services worldwide.</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-linkedin text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram text-xl"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-300 hover:text-white transition-all">Home</a></li>
                        <li><a href="{{ route('quote.create') }}" class="text-gray-300 hover:text-white transition-all">Get Quote</a></li>
                        <li><a href="{{ route('tracking') }}" class="text-gray-300 hover:text-white transition-all">Track Shipment</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition-all">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Services</h4>
                    <ul class="space-y-2">
                        <li class="text-gray-300">Domestic Shipping</li>
                        <li class="text-gray-300">International Shipping</li>
                        <li class="text-gray-300">Express Delivery</li>
                        <li class="text-gray-300">Bulk Shipment</li>
                        <li class="text-gray-300">Dangerous Goods</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-300">
                            <i class="fas fa-phone mr-3 text-indigo-400"></i> +1 (555) 123-4567
                        </li>
                        <li class="flex items-center text-gray-300">
                            <i class="fas fa-envelope mr-3 text-indigo-400"></i> info@swiftcourier.com
                        </li>
                        <li class="flex items-start text-gray-300">
                            <i class="fas fa-map-marker-alt mr-3 mt-1 text-indigo-400"></i> 
                            123 Shipping Street<br>Logistics City, LC 10001
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} SwiftCourier. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('mobile-menu-button');
            
            if (!menu.contains(event.target) && !button.contains(event.target) && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>