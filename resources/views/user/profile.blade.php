@extends('layouts.user')

@section('title', 'My Profile')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center">
        <i class="fas fa-user-circle text-primary-600 mr-3"></i>My Profile
    </h1>
    <p class="text-gray-600">Manage your personal information and account settings</p>
</div>

@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
        <p class="font-semibold mb-2"><i class="fas fa-exclamation-triangle mr-2"></i>Please fix the following errors:</p>
        <ul class="list-disc pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="mb-4">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=200&background=3b82f6&color=fff" 
                     alt="{{ auth()->user()->name }}" 
                     class="w-32 h-32 rounded-full mx-auto border-4 border-primary-100 shadow-lg">
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-1">{{ auth()->user()->name }}</h2>
            <p class="text-gray-600 text-sm mb-4">{{ auth()->user()->email }}</p>
            
            <div class="border-t border-gray-200 pt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">Member Since</span>
                    <span class="font-semibold text-gray-800">{{ auth()->user()->created_at->format('M Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">Account Status</span>
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Active</span>
                </div>
                @if(auth()->user()->isAdmin())
                <div class="flex items-center justify-between">
                    <span class="text-gray-600">Role</span>
                    <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-semibold">
                        <i class="fas fa-crown mr-1"></i>Admin
                    </span>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>Quick Actions
            </h3>
            <div class="space-y-2">
                <a href="{{ route('user.orders') }}" 
                   class="block w-full text-left px-4 py-2 bg-gray-50 hover:bg-primary-50 text-gray-700 hover:text-primary-600 rounded transition">
                    <i class="fas fa-shopping-bag mr-2"></i>My Orders
                </a>
                <a href="{{ route('user.returns') }}" 
                   class="block w-full text-left px-4 py-2 bg-gray-50 hover:bg-primary-50 text-gray-700 hover:text-primary-600 rounded transition">
                    <i class="fas fa-undo-alt mr-2"></i>Returns
                </a>
                <a href="{{ route('affiliate.dashboard') }}" 
                   class="block w-full text-left px-4 py-2 bg-gray-50 hover:bg-primary-50 text-gray-700 hover:text-primary-600 rounded transition">
                    <i class="fas fa-link mr-2"></i>Affiliate Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-edit text-primary-600 mr-2"></i>Personal Information
            </h2>

            <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', auth()->user()->name) }}" 
                               required
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Email (Read-only) -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" 
                               id="email" 
                               value="{{ auth()->user()->email }}" 
                               disabled
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Email cannot be changed. Contact support if needed.</p>
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Phone Number
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                            <i class="fas fa-phone"></i>
                        </span>
                        <input type="text" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', auth()->user()->phone) }}" 
                               placeholder="+880 1700-000000"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Address
                    </label>
                    <div class="relative">
                        <span class="absolute top-3 left-3 text-gray-500">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3" 
                                  placeholder="Enter your full address"
                                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('address', auth()->user()->address) }}</textarea>
                    </div>
                </div>

                <!-- City and Zip -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                            City
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-city"></i>
                            </span>
                            <input type="text" 
                                   id="city" 
                                   name="city" 
                                   value="{{ old('city', auth()->user()->city) }}" 
                                   placeholder="e.g., Dhaka"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label for="zip" class="block text-sm font-medium text-gray-700 mb-2">
                            Postal Code
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                                <i class="fas fa-mail-bulk"></i>
                            </span>
                            <input type="text" 
                                   id="zip" 
                                   name="zip" 
                                   value="{{ old('zip', auth()->user()->zip) }}" 
                                   placeholder="e.g., 1200"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <button type="submit" 
                            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-lg transition shadow-md hover:shadow-lg">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <a href="{{ route('user.dashboard') }}" 
                       class="text-gray-600 hover:text-gray-800 font-medium">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Password Change Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-lock text-primary-600 mr-2"></i>Security
            </h2>
            <p class="text-gray-600 mb-4">Want to change your password?</p>
            <a href="#" 
               class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                <i class="fas fa-key mr-2"></i>Change Password
            </a>
            <p class="text-xs text-gray-500 mt-2">You'll be asked to verify your current password</p>
        </div>

        <!-- Danger Zone -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mt-6">
            <h2 class="text-xl font-bold text-red-800 mb-2 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>Danger Zone
            </h2>
            <p class="text-red-700 text-sm mb-4">Once you delete your account, there is no going back. Please be certain.</p>
            <button onclick="alert('This feature is not yet implemented. Please contact support to delete your account.')" 
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                <i class="fas fa-trash-alt mr-2"></i>Delete Account
            </button>
        </div>
    </div>
</div>
@endsection
