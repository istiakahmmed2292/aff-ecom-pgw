<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ShopEase') }} - @yield('title')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js for Interactive Components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased">
    <!-- Top Bar -->
    <div class="bg-primary-600 text-white text-sm py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span><i class="fas fa-phone mr-2"></i>+880 1700-000000</span>
                <span><i class="fas fa-envelope mr-2"></i>support@shopease.com</span>
            </div>
            <div class="flex items-center space-x-4">
                @auth
                    <span><i class="fas fa-user mr-2"></i>Welcome, {{ auth()->user()->name }}!</span>
                @else
                    <span>Free shipping on orders over ৳1000!</span>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ mobileMenuOpen: false, searchOpen: false }">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 text-2xl font-bold text-primary-600 hover:text-primary-700 transition">
                        <i class="fas fa-shopping-bag"></i>
                        <span>ShopEase</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">Home</a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">Products</a>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">
                                <i class="fas fa-crown mr-1"></i>Admin
                            </a>
                        @endif
                        <a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">
                            <i class="fas fa-user-circle mr-1"></i>Dashboard
                        </a>
                        <a href="{{ route('affiliate.dashboard') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">
                            <i class="fas fa-link mr-1"></i>Affiliate
                        </a>
                    @endauth
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <button @click="searchOpen = !searchOpen" class="text-gray-700 hover:text-primary-600 transition">
                        <i class="fas fa-search text-xl"></i>
                    </button>

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-primary-600 transition">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                    </a>

                    <!-- Auth Links -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 transition">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=3b82f6&color=fff" 
                                     alt="Profile" class="w-8 h-8 rounded-full">
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-50">
                                <a href="{{ route('user.profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>Profile
                                </a>
                                <a href="{{ route('user.orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-box mr-2"></i>Orders
                                </a>
                                <hr class="my-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:block text-gray-700 hover:text-primary-600 font-medium transition">Login</a>
                        <a href="{{ route('register') }}" class="hidden md:block bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition">Register</a>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Search Bar (Expandable) -->
            <div x-show="searchOpen" x-transition class="pb-4">
                <form action="{{ route('products.index') }}" method="GET" class="relative">
                    <input type="text" name="search" placeholder="Search products..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <button type="submit" class="absolute right-3 top-2.5 text-gray-500 hover:text-primary-600">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white border-t">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('home') }}" class="block text-gray-700 hover:text-primary-600 font-medium">Home</a>
                <a href="{{ route('products.index') }}" class="block text-gray-700 hover:text-primary-600 font-medium">Products</a>
                
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block text-gray-700 hover:text-primary-600 font-medium">Admin Panel</a>
                    @endif
                    <a href="{{ route('user.dashboard') }}" class="block text-gray-700 hover:text-primary-600 font-medium">Dashboard</a>
                    <a href="{{ route('affiliate.dashboard') }}" class="block text-gray-700 hover:text-primary-600 font-medium">Affiliate</a>
                @else
                    <a href="{{ route('login') }}" class="block text-gray-700 hover:text-primary-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="block text-primary-600 hover:text-primary-700 font-medium">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        <div class="container mx-auto px-4 py-8">
            <!-- Flash Messages -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl mr-3"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-700 hover:text-green-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-red-700 hover:text-red-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center mb-2">
                                <i class="fas fa-exclamation-triangle text-xl mr-3"></i>
                                <span class="font-semibold">Please fix the following errors:</span>
                            </div>
                            <ul class="list-disc list-inside ml-8 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button @click="show = false" class="text-red-700 hover:text-red-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">ShopEase</h3>
                    <p class="text-sm leading-relaxed">Your one-stop destination for quality products at affordable prices. Shop with confidence!</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="hover:text-primary-400 transition"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="hover:text-primary-400 transition"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="hover:text-primary-400 transition"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="hover:text-primary-400 transition"><i class="fab fa-youtube text-xl"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('products.index') }}" class="hover:text-primary-400 transition">Shop</a></li>
                        <li><a href="{{ route('affiliate.dashboard') }}" class="hover:text-primary-400 transition">Become an Affiliate</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Customer Service</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-primary-400 transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Track Order</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Returns</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Shipping Info</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">Newsletter</h3>
                    <p class="text-sm mb-4">Subscribe to get updates on new products and offers!</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" 
                               class="flex-1 px-4 py-2 rounded-l-lg text-gray-900 focus:outline-none">
                        <button type="submit" class="bg-primary-600 px-4 py-2 rounded-r-lg hover:bg-primary-700 transition">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} ShopEase. All rights reserved. | Built with <i class="fas fa-heart text-red-500"></i> in Bangladesh</p>
            </div>
        </div>
    </footer>

        <!-- Scroll to Top Button -->
        <button id="scrollToTop" 
                class="fixed bottom-8 right-8 bg-primary-600 text-white p-3 rounded-full shadow-lg hover:bg-primary-700 transition opacity-0 pointer-events-none"
                onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
            <i class="fas fa-arrow-up"></i>
        </button>

        <script>
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            window.addEventListener('scroll', function() {
                const scrollBtn = document.getElementById('scrollToTop');
                if (window.pageYOffset > 300) {
                    scrollBtn.classList.remove('opacity-0', 'pointer-events-none');
                    scrollBtn.classList.add('opacity-100');
                } else {
                    scrollBtn.classList.add('opacity-0', 'pointer-events-none');
                    scrollBtn.classList.remove('opacity-100');
                }
            });

            function addToCart(productId, quantity = 1) {
                fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId, quantity: quantity })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('success', data.message);
                        document.getElementById('cart-count').textContent = data.cart_count;
                    } else {
                        showNotification('error', data.message || 'Error adding to cart');
                    }
                })
                .catch(error => showNotification('error', 'Error adding to cart'));
            }

            function showNotification(type, message) {
                const notification = document.createElement('div');
                notification.className = `fixed top-20 right-4 z-50 px-6 py-4 rounded-lg shadow-xl transform transition-all duration-500 translate-x-full ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
                notification.innerHTML = `<div class="flex items-center space-x-3"><i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} text-xl"></i><span>${message}</span></div>`;
                document.body.appendChild(notification);
                setTimeout(() => notification.classList.remove('translate-x-full'), 100);
                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => notification.remove(), 500);
                }, 3000);
            }
        </script>

    @stack('scripts')
</body>
</html>
