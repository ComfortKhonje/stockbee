<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Supabase Realtime Demo - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold text-gray-900">
                            Supabase Realtime Demo
                        </h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-500">
                            Connection Status: <span id="global-connection-status">Checking...</span>
                        </span>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Instructions -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                    <h3 class="text-lg font-medium text-blue-900 mb-2">Realtime Demo Instructions</h3>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• This page demonstrates realtime updates using Supabase PostgreSQL</li>
                        <li>• User changes in the database will appear instantly on this page</li>
                        <li>• Try creating, updating, or deleting users via the API</li>
                        <li>• Watch the connection status indicator for realtime connectivity</li>
                    </ul>
                </div>

                <!-- Realtime Users Component -->
                <div id="realtime-users"></div>

                <!-- API Testing Section -->
                <div class="mt-8 bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">API Testing</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Test User Creation</h4>
                            <button onclick="testCreateUser()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                                Create Test User
                            </button>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Test Role Assignment</h4>
                            <button onclick="testAssignRole()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                                Assign Admin Role
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Connection Info -->
                <div class="mt-6 bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-700 mb-2">Connection Information</h4>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p><strong>Supabase URL:</strong> {{ config('services.supabase.url') }}</p>
                        <p><strong>Database:</strong> PostgreSQL (Supabase)</p>
                        <p><strong>Realtime:</strong> Enabled</p>
                        <p><strong>Auth:</strong> Laravel (Backend) + Supabase (Realtime)</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Test functions for API calls
        async function testCreateUser() {
            try {
                const response = await fetch('/api/users', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        name: 'Test User ' + Date.now(),
                        email: 'test' + Date.now() + '@example.com',
                        password: 'password123',
                        roles: [1] // Assign user role
                    })
                });

                if (response.ok) {
                    console.log('Test user created successfully');
                } else {
                    console.error('Failed to create test user');
                }
            } catch (error) {
                console.error('Error creating test user:', error);
            }
        }

        async function testAssignRole() {
            try {
                // First get a user
                const usersResponse = await fetch('/api/users');
                const usersData = await usersResponse.json();
                const users = usersData.data || usersData;
                
                if (users.length > 0) {
                    const user = users[0];
                    const response = await fetch(`/api/users/${user.id}/assign-role`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            role: 'admin'
                        })
                    });

                    if (response.ok) {
                        console.log('Role assigned successfully');
                    } else {
                        console.error('Failed to assign role');
                    }
                } else {
                    console.log('No users found to assign role to');
                }
            } catch (error) {
                console.error('Error assigning role:', error);
            }
        }

        // Update global connection status
        function updateGlobalConnectionStatus() {
            const statusElement = document.getElementById('global-connection-status');
            if (statusElement && window.realtimeManager) {
                const status = window.realtimeManager.getConnectionStatus();
                statusElement.textContent = status;
                statusElement.className = status === 'OPEN' ? 'text-green-600' : 'text-red-600';
            }
        }

        // Update connection status every 5 seconds
        setInterval(updateGlobalConnectionStatus, 5000);
    </script>
</body>
</html>
