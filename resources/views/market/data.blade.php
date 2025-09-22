@extends('layouts.investor-dashboard')

@section('title', 'Market Data - StockBee')

@section('page-header')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Market Data</h1>
        <p class="mt-1 text-sm text-gray-600">Real-time stock prices and market insights.</p>
    </div>
    <div class="mt-4 sm:mt-0">
        <a href="/stock-prices" 
           class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-yellow-400 to-orange-500 hover:from-yellow-500 hover:to-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
            Live Prices
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Real-time Stock Prices</h2>
    <p class="text-gray-600 mb-4">This page will display real-time market data. For now, you can view the live demo:</p>
    <a href="/stock-prices" 
       class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        View Live Demo
    </a>
</div>
@endsection
