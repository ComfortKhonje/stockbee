@props(['user' => null, 'currentPage' => ''])

@php
    $user = $user ?? auth()->user();
    $currentPage = $currentPage ?: request()->route()->getName();
@endphp

<aside class="bg-white shadow-lg h-screen w-64 fixed left-0 top-0 z-40 flex flex-col">
    <!-- Top Section - Branding -->
    <div class="p-6 border-b border-gray-200">
        <a href="{{ route('broker.dashboard') }}" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-lg">🏢</span>
            </div>
            <div>
                <span class="text-xl font-bold text-gray-900">{{ $user ? $user->getCompanyName() : 'Broker Portal' }}</span>
                <p class="text-xs text-gray-500">Broker Dashboard</p>
            </div>
        </a>
    </div>

    <!-- Main Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('broker.dashboard') }}" 
           class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ $currentPage === 'broker.dashboard' ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xl">📊</span>
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Clients -->
        <a href="{{ route('broker.clients.index') }}" 
           class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ str_starts_with($currentPage, 'broker.clients.') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xl">👥</span>
            <span class="font-medium">Clients</span>
            @if($user && $user->hasRole('broker'))
                <span class="ml-auto bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                    {{ $user->clients()->count() ?? 0 }}
                </span>
            @endif
        </a>

        <!-- Orders -->
        <a href="{{ route('broker.orders.index') }}" 
           class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ str_starts_with($currentPage, 'broker.orders.') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xl">📋</span>
            <span class="font-medium">Orders</span>
            @if($user && $user->hasRole('broker'))
                <span class="ml-auto bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full">
                    {{ $user->pendingOrders()->count() ?? 0 }}
                </span>
            @endif
        </a>

        <!-- Messages -->
        <a href="{{ route('broker.messages.index') }}" 
           class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ str_starts_with($currentPage, 'broker.messages.') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xl">💬</span>
            <span class="font-medium">Messages</span>
            @if($user && $user->hasRole('broker'))
                <span class="ml-auto bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                    {{ $user->unreadMessages()->count() ?? 0 }}
                </span>
            @endif
        </a>

        <!-- Reports -->
        <a href="{{ route('broker.reports.index') }}" 
           class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ str_starts_with($currentPage, 'broker.reports.') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xl">📄</span>
            <span class="font-medium">Reports</span>
        </a>

        <!-- Market Data (for brokers) -->
        <a href="{{ route('broker.market.data') }}" 
           class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ $currentPage === 'broker.market.data' ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <span class="text-xl">📈</span>
            <span class="font-medium">Market Data</span>
        </a>

        <!-- Admin Section (if user is admin) -->
        @if($user && $user->isAdmin())
            <div class="border-t border-gray-200 pt-4 mt-4">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 px-3">Admin</h3>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ str_starts_with($currentPage, 'admin.') ? 'bg-red-50 text-red-700 border-r-2 border-red-500' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <span class="text-xl">⚙️</span>
                    <span class="font-medium">Admin Panel</span>
                </a>
            </div>
        @endif
    </nav>

    <!-- Bottom Section - User Menu -->
    <div class="border-t border-gray-200 p-4">
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" 
                    class="flex items-center space-x-3 w-full p-3 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                    {{ $user ? strtoupper(substr($user->name, 0, 1)) : 'B' }}
                </div>
                <div class="flex-1 text-left">
                    <p class="text-sm font-medium text-gray-900">{{ $user ? $user->getDisplayName() : 'Broker' }}</p>
                    <p class="text-xs text-gray-500">{{ $user ? $user->getCompanyName() : 'Broker Portal' }}</p>
                </div>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute bottom-full left-0 right-0 mb-2 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                <a href="{{ route('broker.profile.edit') }}" 
                   class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <span class="text-lg">👤</span>
                    <span>My Profile</span>
                </a>
                <a href="{{ route('broker.settings.index') }}" 
                   class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <span class="text-lg">⚙️</span>
                    <span>Settings</span>
                </a>
                <a href="{{ route('broker.help.index') }}" 
                   class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    <span class="text-lg">❓</span>
                    <span>Help & Support</span>
                </a>
                <div class="border-t border-gray-200 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="flex items-center space-x-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 w-full text-left">
                        <span class="text-lg">🚪</span>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Overlay -->
<div id="broker-sidebar-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 z-30 hidden md:hidden"></div>

<script>
    function toggleBrokerSidebar() {
        const sidebar = document.querySelector('aside');
        const overlay = document.getElementById('broker-sidebar-overlay');
        
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Close sidebar when clicking overlay
    document.getElementById('broker-sidebar-overlay').addEventListener('click', toggleBrokerSidebar);
</script>
