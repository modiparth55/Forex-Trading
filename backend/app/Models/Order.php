<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_OPEN = 1;
    public const STATUS_FILLED = 2;
    public const STATUS_CANCELLED = 3;

    public const SIDE_BUY = 'buy';
    public const SIDE_SELL = 'sell';

    protected $fillable = [
        'user_id',
        'symbol',
        'side',
        'price',
        'amount',
        'filled_amount',
        'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'amount' => 'decimal:8',
        'filled_amount' => 'decimal:8',
    ];

    /**
     * Get the user that owns the order
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get trades where this order was the buy order
     */
    public function buyTrades(): HasMany
    {
        return $this->hasMany(Trade::class, 'buy_order_id');
    }

    /**
     * Get trades where this order was the sell order
     */
    public function sellTrades(): HasMany
    {
        return $this->hasMany(Trade::class, 'sell_order_id');
    }

    /**
     * Get remaining amount to be filled
     */
    public function getRemainingAmountAttribute(): string
    {
        return bcsub($this->amount, $this->filled_amount, 8);
    }

    /**
     * Get total value in USD
     */
    public function getTotalValueAttribute(): string
    {
        return bcmul($this->amount, $this->price, 2);
    }

    /**
     * Check if order is open
     */
    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    /**
     * Check if order is filled
     */
    public function isFilled(): bool
    {
        return $this->status === self::STATUS_FILLED;
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Mark order as filled
     */
    public function markAsFilled(): void
    {
        $this->update([
            'status' => self::STATUS_FILLED,
            'filled_amount' => $this->amount
        ]);
    }

    /**
     * Mark order as cancelled
     */
    public function markAsCancelled(): void
    {
        $this->update(['status' => self::STATUS_CANCELLED]);
    }

    /**
     * Scope for open orders
     */
    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    /**
     * Scope for buy orders
     */
    public function scopeBuy($query)
    {
        return $query->where('side', self::SIDE_BUY);
    }

    /**
     * Scope for sell orders
     */
    public function scopeSell($query)
    {
        return $query->where('side', self::SIDE_SELL);
    }

    /**
     * Scope for specific symbol
     */
    public function scopeForSymbol($query, $symbol)
    {
        return $query->where('symbol', $symbol);
    }
}