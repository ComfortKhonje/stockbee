<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Stock Prices - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-900">
                            📈 Live Stock Prices
                        </h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-500">
                            Realtime Status: <span id="global-connection-status" class="font-semibold">Checking...</span>
                        </span>
                        <a href="/realtime-demo" class="text-blue-600 hover:text-blue-800 text-sm">
                            Users Demo
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Instructions -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">🚀 Live Stock Price Demo</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-800">
                        <div>
                            <h4 class="font-medium mb-2">Features:</h4>
                            <ul class="space-y-1">
                                <li>• Real-time stock price updates via Supabase</li>
                                <li>• GSAP animations for price changes</li>
                                <li>• Live connection status monitoring</li>
                                <li>• Responsive design with Alpine.js</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium mb-2">Try This:</h4>
                            <ul class="space-y-1">
                                <li>• Use the "Test Price Update" buttons below</li>
                                <li>• Watch the animations when prices change</li>
                                <li>• Monitor the connection status indicator</li>
                                <li>• Refresh to see new data load</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Stock Prices Component -->
                <div id="realtime-stocks"></div>

                <!-- Alpine.js Stock Prices (Alternative Implementation) -->
                <div class="mt-8">
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Alpine.js Implementation</h3>
                        <div id="stock-prices" x-data="window.stockPricesData" x-init="init()">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <span class="text-sm text-gray-500">Connection: </span>
                                    <span class="font-semibold" x-text="connectionStatus"></span>
                                </div>
                                <button @click="loadStocks()" 
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                                    🔄 Refresh
                                </button>
                            </div>
                            
                            <div x-show="loading" class="text-center py-8">
                                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                                <p class="mt-2 text-gray-500">Loading stock prices...</p>
                            </div>
                            
                            <div x-show="!loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <template x-for="stock in stocks" :key="stock.id">
                                    <div class="stock-card-alpine" 
                                         :class="getChangeDirection(stock.change)"
                                         :data-stock-id="stock.id">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <h4 class="font-bold text-lg" x-text="stock.symbol"></h4>
                                                <p class="text-sm text-gray-600" x-text="stock.name"></p>
                                            </div>
                                            <div class="text-right">
                                                <div class="price text-xl font-bold" x-text="formatPrice(stock.price)"></div>
                                                <div class="change" 
                                                     :class="getChangeDirection(stock.change)"
                                                     x-text="formatChange(stock.change) + ' (' + formatChangePercent(stock.change_percent) + ')'"></div>
                                            </div>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Vol: <span x-text="stock.volume.toLocaleString()"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testing Section -->
                <div class="mt-8 bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">🧪 Test Stock Price Updates</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Create Test Stock</h4>
                            <button onclick="createTestStock()" 
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm w-full">
                                📈 Add AAPL Stock
                            </button>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Update Stock Price</h4>
                            <button onclick="updateStockPrice()" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm w-full">
                                💰 Update AAPL Price
                            </button>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Bulk Update</h4>
                            <button onclick="bulkUpdateStocks()" 
                                    class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded text-sm w-full">
                                📊 Update Multiple
                            </button>
                        </div>
                    </div>
                </div>

                <!-- API Information -->
                <div class="mt-6 bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-700 mb-2">API Endpoints</h4>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p><strong>GET</strong> /api/stocks - List all stocks</p>
                        <p><strong>POST</strong> /api/stocks - Create new stock</p>
                        <p><strong>PUT</strong> /api/stocks/{id} - Update stock</p>
                        <p><strong>POST</strong> /api/stocks/bulk-update - Bulk update prices</p>
                        <p><strong>GET</strong> /api/stocks/summary - Market summary</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Test functions for stock price updates
        async function createTestStock() {
            try {
                const response = await fetch('/api/stocks', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        symbol: 'AAPL',
                        name: 'Apple Inc.',
                        price: 150.25,
                        previous_price: 148.50,
                        volume: 45000000,
                        high: 152.00,
                        low: 147.80,
                        open: 148.50,
                        market_cap: 2400000000000,
                        currency: 'USD'
                    })
                });

                if (response.ok) {
                    console.log('Test stock created successfully');
                } else {
                    console.error('Failed to create test stock');
                }
            } catch (error) {
                console.error('Error creating test stock:', error);
            }
        }

        async function updateStockPrice() {
            try {
                // First get the stock
                const stocksResponse = await fetch('/api/stocks?symbol=AAPL');
                const stocksData = await stocksResponse.json();
                const stocks = stocksData.data || stocksData;
                
                if (stocks.length > 0) {
                    const stock = stocks[0];
                    const newPrice = stock.price + (Math.random() - 0.5) * 5; // Random price change
                    
                    const response = await fetch(`/api/stocks/${stock.id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            price: newPrice,
                            volume: stock.volume + Math.floor(Math.random() * 1000000)
                        })
                    });

                    if (response.ok) {
                        console.log('Stock price updated successfully');
                    } else {
                        console.error('Failed to update stock price');
                    }
                } else {
                    console.log('No AAPL stock found. Create one first.');
                }
            } catch (error) {
                console.error('Error updating stock price:', error);
            }
        }

        async function bulkUpdateStocks() {
            try {
                const response = await fetch('/api/stocks/bulk-update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        updates: [
                            { symbol: 'AAPL', price: 150 + Math.random() * 10, volume: 45000000 },
                            { symbol: 'GOOGL', price: 2800 + Math.random() * 100, volume: 1200000 },
                            { symbol: 'MSFT', price: 300 + Math.random() * 20, volume: 25000000 },
                            { symbol: 'TSLA', price: 800 + Math.random() * 50, volume: 18000000 },
                            { symbol: 'AMZN', price: 3200 + Math.random() * 200, volume: 8000000 }
                        ]
                    })
                });

                if (response.ok) {
                    console.log('Bulk update completed successfully');
                } else {
                    console.error('Failed to bulk update stocks');
                }
            } catch (error) {
                console.error('Error bulk updating stocks:', error);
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

    <!-- Alpine.js Stock Card Styles -->
    <style>
        .stock-card-alpine {
            background: white;
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #e5e7eb;
        }

        .stock-card-alpine.up {
            border-left-color: #10b981;
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        }

        .stock-card-alpine.down {
            border-left-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);
        }

        .stock-card-alpine.neutral {
            border-left-color: #6b7280;
        }

        .stock-card-alpine:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .stock-card-alpine .price {
            transition: all 0.3s ease;
        }

        .stock-card-alpine .change.up {
            color: #10b981;
        }

        .stock-card-alpine .change.down {
            color: #ef4444;
        }

        .stock-card-alpine .change.neutral {
            color: #6b7280;
        }
    </style>
</body>
</html>
