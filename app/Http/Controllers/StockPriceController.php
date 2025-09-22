<?php

namespace App\Http\Controllers;

use App\Models\StockPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockPriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StockPrice::active();

        // Filter by symbol if provided
        if ($request->has('symbol')) {
            $query->where('symbol', 'like', '%' . $request->symbol . '%');
        }

        // Filter by change direction
        if ($request->has('direction')) {
            switch ($request->direction) {
                case 'gainers':
                    $query->topGainers();
                    break;
                case 'losers':
                    $query->topLosers();
                    break;
                case 'up':
                    $query->where('change', '>', 0);
                    break;
                case 'down':
                    $query->where('change', '<', 0);
                    break;
            }
        }

        // Default ordering
        if (!$request->has('direction')) {
            $query->orderBy('volume', 'desc');
        }

        $stocks = $query->paginate($request->get('per_page', 20));
        
        return response()->json($stocks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'symbol' => 'required|string|max:10|unique:stock_prices',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'previous_price' => 'nullable|numeric|min:0',
            'volume' => 'nullable|integer|min:0',
            'high' => 'nullable|numeric|min:0',
            'low' => 'nullable|numeric|min:0',
            'open' => 'nullable|numeric|min:0',
            'market_cap' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:3',
        ]);

        // Calculate change and change_percent
        if (isset($validated['previous_price']) && $validated['previous_price'] > 0) {
            $validated['change'] = $validated['price'] - $validated['previous_price'];
            $validated['change_percent'] = ($validated['change'] / $validated['previous_price']) * 100;
        } else {
            $validated['change'] = 0;
            $validated['change_percent'] = 0;
        }

        $validated['last_updated'] = now();

        $stock = StockPrice::create($validated);
        return response()->json($stock, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stock = StockPrice::findOrFail($id);
        return response()->json($stock);
    }

    /**
     * Display stock by symbol.
     */
    public function showBySymbol(string $symbol)
    {
        $stock = StockPrice::where('symbol', strtoupper($symbol))->firstOrFail();
        return response()->json($stock);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $stock = StockPrice::findOrFail($id);

        $validated = $request->validate([
            'price' => 'sometimes|numeric|min:0',
            'previous_price' => 'nullable|numeric|min:0',
            'volume' => 'nullable|integer|min:0',
            'high' => 'nullable|numeric|min:0',
            'low' => 'nullable|numeric|min:0',
            'open' => 'nullable|numeric|min:0',
            'market_cap' => 'nullable|numeric|min:0',
        ]);

        // Calculate change and change_percent if price is being updated
        if (isset($validated['price'])) {
            $previousPrice = $validated['previous_price'] ?? $stock->previous_price;
            if ($previousPrice && $previousPrice > 0) {
                $validated['change'] = $validated['price'] - $previousPrice;
                $validated['change_percent'] = ($validated['change'] / $previousPrice) * 100;
            }
            $validated['last_updated'] = now();
        }

        $stock->update($validated);
        return response()->json($stock);
    }

    /**
     * Bulk update stock prices (for real-time updates).
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'updates' => 'required|array',
            'updates.*.symbol' => 'required|string',
            'updates.*.price' => 'required|numeric|min:0',
            'updates.*.volume' => 'nullable|integer|min:0',
        ]);

        $results = [];

        foreach ($validated['updates'] as $update) {
            $stock = StockPrice::where('symbol', strtoupper($update['symbol']))->first();
            
            if ($stock) {
                $previousPrice = $stock->price;
                $newPrice = $update['price'];
                
                $stock->update([
                    'price' => $newPrice,
                    'previous_price' => $previousPrice,
                    'change' => $newPrice - $previousPrice,
                    'change_percent' => (($newPrice - $previousPrice) / $previousPrice) * 100,
                    'volume' => $update['volume'] ?? $stock->volume,
                    'last_updated' => now(),
                ]);

                $results[] = $stock->fresh();
            }
        }

        return response()->json($results);
    }

    /**
     * Get market summary.
     */
    public function summary()
    {
        $summary = [
            'total_stocks' => StockPrice::active()->count(),
            'gainers' => StockPrice::where('change', '>', 0)->count(),
            'losers' => StockPrice::where('change', '<', 0)->count(),
            'unchanged' => StockPrice::where('change', 0)->count(),
            'total_volume' => StockPrice::sum('volume'),
            'top_gainer' => StockPrice::topGainers()->first(),
            'top_loser' => StockPrice::topLosers()->first(),
            'most_active' => StockPrice::orderBy('volume', 'desc')->first(),
        ];

        return response()->json($summary);
    }

    /**
     * Get top gainers.
     */
    public function topGainers()
    {
        $gainers = StockPrice::topGainers()->limit(10)->get();
        return response()->json($gainers);
    }

    /**
     * Get top losers.
     */
    public function topLosers()
    {
        $losers = StockPrice::topLosers()->limit(10)->get();
        return response()->json($losers);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stock = StockPrice::findOrFail($id);
        $stock->delete();
        return response()->json(['message' => 'Stock deleted successfully']);
    }
}
