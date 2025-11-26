@extends('layouts.app')

@section('title', 'Become an Affiliate')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-lg shadow-xl p-8 md:p-12 mb-8 text-white">
        <div class="flex items-center justify-center mb-6">
            <i class="fas fa-handshake text-6xl opacity-90"></i>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-center mb-4">Join Our Affiliate Program</h1>
        <p class="text-lg text-center text-primary-100 max-w-2xl mx-auto">
            Start earning commission by promoting our products. It's free, easy, and rewarding!
        </p>
    </div>

    <!-- Benefits Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-star text-yellow-500 mr-3"></i>Why Become an Affiliate?
        </h2>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div class="flex items-start space-x-4">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-dollar-sign text-2xl text-green-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Earn Commission</h3>
                    <p class="text-gray-600 text-sm">Get paid for every successful sale through your referral link</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-chart-line text-2xl text-blue-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Real-Time Tracking</h3>
                    <p class="text-gray-600 text-sm">Monitor your clicks, conversions, and earnings in real-time</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-link text-2xl text-purple-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Unique Referral Code</h3>
                    <p class="text-gray-600 text-sm">Get your own unique referral code to share with your network</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="bg-orange-100 p-3 rounded-lg">
                    <i class="fas fa-wallet text-2xl text-orange-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Easy Withdrawals</h3>
                    <p class="text-gray-600 text-sm">Request payouts anytime once you reach the minimum threshold</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-lightbulb text-yellow-500 mr-3"></i>How It Works
        </h2>

        <div class="space-y-6">
            <div class="flex items-start space-x-4">
                <div class="bg-primary-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold flex-shrink-0">1</div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Create Your Affiliate Account</h3>
                    <p class="text-gray-600 text-sm">Click the button below to instantly create your affiliate account and get your unique referral code</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="bg-primary-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold flex-shrink-0">2</div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Share Your Link</h3>
                    <p class="text-gray-600 text-sm">Promote our products using your unique referral link on social media, blogs, or directly to friends</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="bg-primary-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold flex-shrink-0">3</div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Earn Commission</h3>
                    <p class="text-gray-600 text-sm">When someone makes a purchase through your link, you earn commission automatically</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <div class="bg-primary-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold flex-shrink-0">4</div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Get Paid</h3>
                    <p class="text-gray-600 text-sm">Request withdrawal once you reach the minimum threshold and receive your earnings</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions -->
    <div class="bg-gray-50 rounded-lg shadow-md p-8 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-file-contract text-gray-600 mr-3"></i>Terms & Conditions
        </h2>
        <ul class="space-y-2 text-sm text-gray-600">
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                <span>Commission rates vary by product category and will be displayed in your dashboard</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                <span>Minimum withdrawal amount is ৳1000</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                <span>Commissions are credited after order completion (not cancelled or returned)</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                <span>Fraudulent activities will result in account termination and forfeiture of earnings</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                <span>Referral cookies are valid for 30 days from the initial click</span>
            </li>
        </ul>
    </div>

    <!-- CTA -->
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Ready to Start Earning?</h2>
        <p class="text-gray-600 mb-6">Join thousands of affiliates who are already earning with us!</p>
        
        <form action="{{ route('affiliate.create') }}" method="POST" class="inline-block">
            @csrf
            <button type="submit" 
                    class="bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-bold px-8 py-4 rounded-lg shadow-lg transform transition hover:scale-105">
                <i class="fas fa-rocket mr-2"></i>Create My Affiliate Account Now
            </button>
        </form>

        <p class="text-xs text-gray-500 mt-4">
            By creating an account, you agree to our affiliate terms and conditions
        </p>
    </div>
</div>
@endsection
