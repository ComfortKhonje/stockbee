<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockPrice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'symbol',
        'name',
        'price',
        'previous_price',
        'change',
        'change_percent',
        'volume',
        'high',
        'low',
        'open',
        'market_cap',
        'currency',
        'last_updated',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'previous_price' => 'decimal:2',
        'change' => 'decimal:2',
        'change_percent' => 'decimal:2',
        'volume' => 'integer',
        'high' => 'decimal:2',
        'low' => 'decimal:2',
        'open' => 'decimal:2',
        'market_cap' => 'decimal:2',
        'last_updated' => 'datetime',
    ];

    /**
     * Scope a query to only include active stocks.
     */
    public function scopeActive($query)
    {
        return $query->whereNotNull('price');
    }

    /**
     * Scope a query to order by change percentage.
     */
    public function scopeTopGainers($query)
    {
        return $query->orderBy('change_percent', 'desc');
    }

    /**
     * Scope a query to order by change percentage (descending for losers).
     */
    public function scopeTopLosers($query)
    {
        return $query->orderBy('change_percent', 'asc');
    }

    /**
     * Get formatted price.
     */
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Get formatted change.
     */
    public function getFormattedChangeAttribute()
    {
        $sign = $this->change >= 0 ? '+' : '';
        return $sign . '$' . number_format($this->change, 2);
    }

    /**
     * Get formatted change percentage.
     */
    public function getFormattedChangePercentAttribute()
    {
        $sign = $this->change_percent >= 0 ? '+' : '';
        return $sign . number_format($this->change_percent, 2) . '%';
    }

    /**
     * Get formatted volume.
     */
    public function getFormattedVolumeAttribute()
    {
        if ($this->volume >= 1000000) {
            return number_format($this->volume / 1000000, 1) . 'M';
        } elseif ($this->volume >= 1000) {
            return number_format($this->volume / 1000, 1) . 'K';
        }
        return number_format($this->volume);
    }

    /**
     * Get change direction for styling.
     */
    public function getChangeDirectionAttribute()
    {
        if ($this->change > 0) return 'up';
        if ($this->change < 0) return 'down';
        return 'neutral';
    }
}
