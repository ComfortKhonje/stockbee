@extends('layouts.public')

@section('title', 'StockBee - Smart Investment Platform')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-yellow-400 to-orange-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                Smart Investment
                <span class="block text-yellow-100">Made Simple</span>
            </h1>
            <p class="text-xl text-yellow-100 mb-8 max-w-3xl mx-auto">
                Connect with trusted brokers, access real-time market data, and make informed investment decisions
                with StockBee's intelligent platform.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="bg-white text-orange-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                    Get Started Free
                </a>
                <a href="#how-it-works"
                   class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-orange-600 transition-colors">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<section id="how-it-works" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Our platform makes investing accessible and transparent for everyone.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl">🔍</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">1. Find Your Broker</h3>
                <p class="text-gray-600">
                    Browse our network of verified brokers and find the perfect match for your investment goals.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl">📊</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">2. Access Market Data</h3>
                <p class="text-gray-600">
                    Get real-time stock prices, market insights, and comprehensive analytics to make informed decisions.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl">💼</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">3. Start Investing</h3>
                <p class="text-gray-600">
                    Execute trades through your chosen broker with full transparency and real-time updates.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- For Investors Section -->
<section id="for-investors" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">For Investors</h2>
                <p class="text-xl text-gray-600 mb-8">
                    Take control of your investments with our comprehensive platform designed for individual investors.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Real-time market data and analytics</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Connect with verified brokers</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Portfolio tracking and management</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Educational resources and insights</span>
                    </li>
                </ul>
                <div class="mt-8">
                    <a href="{{ route('register') }}"
                       class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-8 py-3 rounded-lg font-semibold hover:from-yellow-500 hover:to-orange-600 transition-all duration-200 shadow-md hover:shadow-lg">
                        Start Investing Today
                    </a>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-xl p-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Live Market Data</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-900">AAPL</span>
                        <div class="text-right">
                            <div class="text-lg font-semibold text-gray-900">$150.25</div>
                            <div class="text-sm text-green-600">+1.2%</div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-900">GOOGL</span>
                        <div class="text-right">
                            <div class="text-lg font-semibold text-gray-900">$2,850.75</div>
                            <div class="text-sm text-green-600">+0.8%</div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium text-gray-900">TSLA</span>
                        <div class="text-right">
                            <div class="text-lg font-semibold text-gray-900">$825.60</div>
                            <div class="text-sm text-red-600">-1.1%</div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <a href="/stock-prices" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View Full Market Data →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- For Brokers Section -->
<section id="for-brokers" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1">
                <div class="bg-white rounded-lg shadow-xl p-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Broker Dashboard</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-2">
                            <span class="text-sm text-gray-600">Active Clients</span>
                            <span class="font-semibold text-gray-900">47</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-sm text-gray-600">Pending Orders</span>
                            <span class="font-semibold text-orange-600">12</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-sm text-gray-600">Total Volume</span>
                            <span class="font-semibold text-gray-900">$2.4M</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-sm text-gray-600">Unread Messages</span>
                            <span class="font-semibold text-green-600">8</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">For Brokers</h2>
                <p class="text-xl text-gray-600 mb-8">
                    Manage your clients and grow your business with our comprehensive broker tools and platform.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Client management and communication</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Order management and execution</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Compliance and reporting tools</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Real-time market data access</span>
                    </li>
                </ul>
                <div class="mt-8">
                    <a href="{{ route('register') }}"
                       class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 shadow-md hover:shadow-lg">
                        Join as Broker
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-yellow-400 to-orange-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
            Ready to Start Your Investment Journey?
        </h2>
        <p class="text-xl text-yellow-100 mb-8 max-w-2xl mx-auto">
            Join thousands of investors and brokers who trust StockBee for their investment needs.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}"
               class="bg-white text-orange-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition-colors shadow-lg">
                Get Started Free
            </a>
            <a href="/stock-prices"
               class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-orange-600 transition-colors">
                View Live Prices
            </a>
        </div>
    </div>
</section>
@endsection
