@extends('layouts.investor-dashboard')

@section('title', 'Brokers - StockBee')

@section('page-header')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Brokers</h1>
        <p class="mt-1 text-sm text-gray-600">Connect with verified brokers to start investing.</p>
    </div>
</div>
@endsection

@section('content')
@if(!auth()->user()->canAccessBrokers())
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800">
                    Verification Required
                </h3>
                <div class="mt-2 text-sm text-yellow-700">
                    <p>Please complete your KYC verification to access the broker network.</p>
                </div>
                <div class="mt-3">
                    <a href="/kyc/verify" 
                       class="bg-yellow-100 px-3 py-2 rounded-md text-sm font-medium text-yellow-800 hover:bg-yellow-200 transition-colors">
                        Start Verification
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Sample Broker Cards -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <span class="text-blue-600 text-xl font-bold">CC</span>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Continental Capital</h3>
                <p class="text-sm text-gray-500">Verified Broker</p>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Full-service investment firm specializing in equity trading and portfolio management.</p>
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
                <span class="font-medium">Rating:</span> 4.8/5
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                Connect
            </button>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <span class="text-green-600 text-xl font-bold">GF</span>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Global Finance</h3>
                <p class="text-sm text-gray-500">Verified Broker</p>
            </div>
        </div>
        <p class="text-gray-600 mb-4">International brokerage with expertise in global markets and currency trading.</p>
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
                <span class="font-medium">Rating:</span> 4.6/5
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                Connect
            </button>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <span class="text-purple-600 text-xl font-bold">ST</span>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Smart Trading</h3>
                <p class="text-sm text-gray-500">Verified Broker</p>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Technology-driven brokerage offering advanced trading tools and analytics.</p>
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
                <span class="font-medium">Rating:</span> 4.9/5
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                Connect
            </button>
        </div>
    </div>
</div>
@endsection
