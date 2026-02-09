<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'amount',
        'locked_amount'
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'locked_amount' => 'decimal:8',
    ];

    /**
     * Get the user that owns the asset
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get available amount (not locked)
     */
    public function getAvailableAmountAttribute(): string
    {
        return bcadd('0', bcsub($this->amount, $this->locked_amount, 8), 8);
    }

    /**
     * Lock amount for sell order
     */
    public function lockAmount(string $amount): void
    {
        $this->locked_amount = bcadd($this->locked_amount, $amount, 8);
        $this->save();
    }

    /**
     * Unlock amount when cancelling sell order
     */
    public function unlockAmount(string $amount): void
    {
        $this->locked_amount = bcsub($this->locked_amount, $amount, 8);
        $this->save();
    }

    /**
     * Reduce amount after successful sale
     */
    public function reduceAmount(string $amount): void
    {
        $this->amount = bcsub($this->amount, $amount, 8);
        $this->locked_amount = bcsub($this->locked_amount, $amount, 8);
        $this->save();
    }

    /**
     * Add amount after successful purchase
     */
    public function addAmount(string $amount): void
    {
        $this->amount = bcadd($this->amount, $amount, 8);
        $this->save();
    }
}