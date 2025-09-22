<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_prices', function (Blueprint $table) {
            $table->id();
            $table->string('symbol')->unique(); // Stock symbol (e.g., AAPL, GOOGL)
            $table->string('name'); // Company name
            $table->decimal('price', 10, 2); // Current price
            $table->decimal('previous_price', 10, 2)->nullable(); // Previous price for comparison
            $table->decimal('change', 10, 2)->default(0); // Price change
            $table->decimal('change_percent', 5, 2)->default(0); // Percentage change
            $table->bigInteger('volume')->default(0); // Trading volume
            $table->decimal('high', 10, 2)->nullable(); // Day's high
            $table->decimal('low', 10, 2)->nullable(); // Day's low
            $table->decimal('open', 10, 2)->nullable(); // Opening price
            $table->decimal('market_cap', 15, 2)->nullable(); // Market capitalization
            $table->string('currency', 3)->default('USD'); // Currency
            $table->timestamp('last_updated')->useCurrent(); // Last update timestamp
            $table->timestamps();
            
            // Indexes for performance
            $table->index('symbol');
            $table->index('last_updated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_prices');
    }
};
