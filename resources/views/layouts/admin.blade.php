<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin Panel</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @stack('styles')
</head>
<body class="bg-gray-100">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-gray-900 to-gray-800 text-white shadow-2xl transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex items-center justify-between p-6 border-b border-gray-700">
                <div class="flex items-center space-x-2 text-xl font-bold">
                    <i class="fas fa-crown text-yellow-400"></i>
                    <span>Admin Panel</span>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-300 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Products -->
                <div x-data="{ open: {{ request()->routeIs('admin.products*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-box w-5"></i>
                            <span>Products</span>
                        </div>
                        <i class="fas fa-chevron-down text-sm transition-transform" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-transition class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-700">All Products</a>
                        <a href="{{ route('admin.products.create') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-700">Add Product</a>
                    </div>
                </div>

                <!-- Orders -->
                <div x-data="{ open: {{ request()->routeIs('admin.orders*') ? 'true' : 'false' }} }">
                    <button @click="open = !open" 
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.orders*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-shopping-cart w-5"></i>
                            <span>Orders</span>
                        </div>
                        <i class="fas fa-chevron-down text-sm transition-transform" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-transition class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-700">All Orders</a>
                        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-700">Pending</a>
                        <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white rounded-lg hover:bg-gray-700">Completed</a>
                    </div>
                </div>

                <a href="{{ route('admin.returns.index') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.returns*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fas fa-undo w-5"></i>
                    <span>Returns</span>
                </a>

                <a href="{{ route('admin.damages.index') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.damages*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                    <i class="fas fa-exclamation-triangle w-5"></i>
                    <span>Damages</span>
                </a>

                <hr class="my-4 border-gray-700">

                <a href="{{ route('home') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 transition">
                    <i class="fas fa-store w-5"></i>
                    <span>View Store</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-900/20 transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm z-10">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarOpen = true" class="lg:hidden text-gray-600 hover:text-gray-800">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title')</h1>
                    </div>

                    <div class="flex items-center space-x-6">
                        <!-- Quick Stats -->
                        <div class="hidden md:flex items-center space-x-4 text-sm">
                            <div class="flex items-center space-x-2 text-green-600">
                                <i class="fas fa-arrow-up"></i>
                                <span class="font-semibold">Sales Up</span>
                            </div>
                            <div class="flex items-center space-x-2 text-blue-600">
                                <i class="fas fa-shopping-bag"></i>
                                <span class="font-semibold">Active Orders</span>
                            </div>
                        </div>

                        <!-- Profile -->
                        <div class="flex items-center space-x-3" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=f59e0b&color=fff" 
                                     alt="Admin" class="w-10 h-10 rounded-full ring-2 ring-yellow-400">
                                <div class="text-left hidden md:block">
                                    <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">Administrator</p>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-lg flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-2xl mr-3"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-green-700 hover:text-green-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-lg flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-red-700 hover:text-red-900">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-lg">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-exclamation-triangle text-xl mr-3"></i>
                                    <span class="font-semibold">Please fix the following errors:</span>
                                </div>
                                <ul class="list-disc list-inside ml-8 space-y-1 text-sm">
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
            </main>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    </script>

    @stack('scripts')
</body>
</html>
