@props(['user' => null, 'title' => 'Dashboard', 'showMobileMenu' => true])

@php
    $user = $user ?? auth()->user();
@endphp

<header class="bg-white shadow-sm border-b border-gray-200 h-16 flex items-center justify-between px-4 md:px-6">
    <!-- Left Section -->
    <div class="flex items-center space-x-4">
        <!-- Mobile Menu Button -->
        @if($showMobileMenu)
            <button onclick="toggleSidebar()" 
                    class="md:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-yellow-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        @endif

        <!-- Page Title -->
        <h1 class="text-xl font-semibold text-gray-900">{{ $title }}</h1>
    </div>

    <!-- Right Section -->
    <div class="flex items-center space-x-4">
        <!-- KYC Status Indicator -->
        @if($user)
            <x-kyc-status :user="$user" size="sm" />
        @endif

        <!-- Notifications -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" 
                    class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-yellow-500 relative">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                @if($user && $user->unreadNotifications()->count() > 0)
                    <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                        {{ $user->unreadNotifications()->count() }}
                    </span>
                @endif
            </button>

            <!-- Notifications Dropdown -->
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    @if($user && $user->notifications()->count() > 0)
                        @foreach($user->notifications()->latest()->take(5)->get() as $notification)
                            <div class="p-4 border-b border-gray-100 hover:bg-gray-50">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        @if($notification->type === 'trade_executed')
                                            <span class="text-green-500 text-lg">📈</span>
                                        @elseif($notification->type === 'kyc_approved')
                                            <span class="text-blue-500 text-lg">✅</span>
                                        @elseif($notification->type === 'message_received')
                                            <span class="text-purple-500 text-lg">💬</span>
                                        @else
                                            <span class="text-gray-500 text-lg">🔔</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                                        <p class="text-sm text-gray-600">{{ $notification->body }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="p-8 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <p class="mt-2 text-sm">No notifications yet</p>
                        </div>
                    @endif
                </div>
                @if($user && $user->notifications()->count() > 5)
                    <div class="p-4 border-t border-gray-200">
                        <a href="{{ route('notifications.index') }}" 
                           class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all notifications
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- User Menu (Mobile) -->
        <div class="md:hidden relative" x-data="{ open: false }">
            <button @click="open = !open" 
                    class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-yellow-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </button>

            <!-- Mobile User Menu -->
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                <div class="py-1">
                    <a href="{{ route('profile.edit') }}" 
                       class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <span class="text-lg">👤</span>
                        <span>My Profile</span>
                    </a>
                    <a href="{{ route('settings.index') }}" 
                       class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <span class="text-lg">⚙️</span>
                        <span>Settings</span>
                    </a>
                    <a href="{{ route('help.index') }}" 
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
    </div>
</header>

<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('aside');
        const overlay = document.getElementById('sidebar-overlay') || document.getElementById('broker-sidebar-overlay');
        
        if (sidebar) {
            sidebar.classList.toggle('-translate-x-full');
        }
        if (overlay) {
            overlay.classList.toggle('hidden');
        }
    }
</script>
