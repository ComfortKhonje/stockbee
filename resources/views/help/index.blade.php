@extends('layouts.investor-dashboard')

@section('title', 'Help & Support - StockBee')

@section('page-header')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Help & Support</h1>
        <p class="mt-1 text-sm text-gray-600">Get help and support for your StockBee account.</p>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Help Topics -->
    <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Frequently Asked Questions</h3>
                
                <div class="space-y-4">
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-4 py-3 text-left flex items-center justify-between hover:bg-gray-50">
                            <span class="font-medium text-gray-900">How do I complete KYC verification?</span>
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-4 pb-3 text-sm text-gray-600">
                            <p>To complete KYC verification, go to your profile settings and upload the required documents including a government-issued ID and proof of address.</p>
                        </div>
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-4 py-3 text-left flex items-center justify-between hover:bg-gray-50">
                            <span class="font-medium text-gray-900">How do I connect with brokers?</span>
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-4 pb-3 text-sm text-gray-600">
                            <p>Once your KYC is verified, you can browse and connect with verified brokers through the Brokers section in your dashboard.</p>
                        </div>
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg">
                        <button class="w-full px-4 py-3 text-left flex items-center justify-between hover:bg-gray-50">
                            <span class="font-medium text-gray-900">How do I place a trade order?</span>
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="px-4 pb-3 text-sm text-gray-600">
                            <p>After connecting with a broker, you can place trade orders through their platform. Your broker will handle the execution and provide updates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Support -->
    <div class="space-y-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Contact Support</h3>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <span class="text-blue-600 text-sm">📧</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">Email Support</p>
                            <p class="text-sm text-gray-500">support@stockbee.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="text-green-600 text-sm">💬</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">Live Chat</p>
                            <p class="text-sm text-gray-500">Available 24/7</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <span class="text-purple-600 text-sm">📞</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">Phone Support</p>
                            <p class="text-sm text-gray-500">+1 (555) 123-4567</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="/kyc/verify" 
                       class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <span class="mr-2">📋</span>
                        Complete KYC
                    </a>
                    <a href="/brokers" 
                       class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <span class="mr-2">🤝</span>
                        Find Brokers
                    </a>
                    <a href="/learn" 
                       class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <span class="mr-2">📚</span>
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
