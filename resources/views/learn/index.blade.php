@extends('layouts.investor-dashboard')

@section('title', 'Learn - StockBee')

@section('page-header')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Learn</h1>
        <p class="mt-1 text-sm text-gray-600">Educational resources to improve your investment knowledge.</p>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Learning Modules -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <span class="text-blue-600 text-xl">📚</span>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Investment Basics</h3>
                <p class="text-sm text-gray-500">Beginner Level</p>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Learn the fundamentals of investing, including stocks, bonds, and market basics.</p>
        <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
            Start Learning
        </button>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <span class="text-green-600 text-xl">📊</span>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Technical Analysis</h3>
                <p class="text-sm text-gray-500">Intermediate Level</p>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Master chart patterns, indicators, and technical analysis techniques.</p>
        <button class="w-full bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-green-700 transition-colors">
            Start Learning
        </button>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <span class="text-purple-600 text-xl">💼</span>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Portfolio Management</h3>
                <p class="text-sm text-gray-500">Advanced Level</p>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Advanced strategies for portfolio construction and risk management.</p>
        <button class="w-full bg-purple-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-purple-700 transition-colors">
            Start Learning
        </button>
    </div>
</div>
@endsection
