<?php

namespace App\Services;

use App\Events\OrderMatched;
use App\Models\Order;
use App\Models\Trade;
use Illuminate\Support\Facades\DB;

class OrderMatchingService
{
    const COMMISSION_RATE = 0.015; // 1.5%

    /**
     * Try to match a new order with existing orders
     */
    public function matchOrder(Order $newOrder): void
    {
        if ($newOrder->side === Order::SIDE_BUY) {
            $this->matchBuyOrder($newOrder);
        } else {
            $this->matchSellOrder($newOrder);
        }
    }

    /**
     * Match a buy order with sell orders
     */
    private function matchBuyOrder(Order $buyOrder): void
    {
        // Find sell orders that can be matched (price <= buy price)
        $sellOrders = Order::open()
            ->sell()
            ->forSymbol($buyOrder->symbol)
            ->where('price', '<=', $buyOrder->price)
            ->orderBy('price', 'asc') // Best price first
            ->orderBy('created_at', 'asc') // First in time
            ->get();

        foreach ($sellOrders as $sellOrder) {
            if ($buyOrder->isFilled() || !$buyOrder->isOpen()) {
                break;
            }

            $this->executeTrade($buyOrder, $sellOrder);
        }
    }

    /**
     * Match a sell order with buy orders
     */
    private function matchSellOrder(Order $sellOrder): void
    {
        // Find buy orders that can be matched (price >= sell price)
        $buyOrders = Order::open()
            ->buy()
            ->forSymbol($sellOrder->symbol)
            ->where('price', '>=', $sellOrder->price)
            ->orderBy('price', 'desc') // Best price first
            ->orderBy('created_at', 'asc') // First in time
            ->get();

        foreach ($buyOrders as $buyOrder) {
            if ($sellOrder->isFilled() || !$sellOrder->isOpen()) {
                break;
            }

            $this->executeTrade($buyOrder, $sellOrder);
        }
    }

    /**
     * Execute a trade between buy and sell orders
     */
    private function executeTrade(Order $buyOrder, Order $sellOrder): void
    {
        // Use the older order's price (price time priority)
        $tradePrice = $buyOrder->created_at < $sellOrder->created_at 
            ? $buyOrder->price 
            : $sellOrder->price;

        // Trade amount is the minimum of remaining amounts
        $tradeAmount = bccomp($buyOrder->remaining_amount, $sellOrder->remaining_amount, 8) <= 0
            ? $buyOrder->remaining_amount
            : $sellOrder->remaining_amount;

        // Calculate total value and commission
        $totalValue = bcmul($tradePrice, $tradeAmount, 2);
        $commission = bcmul($totalValue, (string)self::COMMISSION_RATE, 2);

        try {
            DB::beginTransaction();

            // Create trade record
            $trade = Trade::create([
                'buy_order_id' => $buyOrder->id,
                'sell_order_id' => $sellOrder->id,
                'buyer_id' => $buyOrder->user_id,
                'seller_id' => $sellOrder->user_id,
                'symbol' => $buyOrder->symbol,
                'price' => $tradePrice,
                'amount' => $tradeAmount,
                'total' => $totalValue,
                'commission' => $commission,
            ]);

            // Update buyer's assets (add crypto)
            $buyerAsset = $buyOrder->user->getOrCreateAsset($buyOrder->symbol);
            $buyerAsset->addAmount($tradeAmount);

            // Update seller's assets (reduce crypto and unlock)
            $sellerAsset = $sellOrder->user->getOrCreateAsset($sellOrder->symbol);
            $sellerAsset->reduceAmount($tradeAmount);

            // Update seller's balance (add USD minus commission)
            $sellerProceeds = bcsub($totalValue, $commission, 2);
            $sellOrder->user->addBalance($sellerProceeds);

            // Update order filled amounts
            $buyOrder->filled_amount = bcadd($buyOrder->filled_amount, $tradeAmount, 8);
            $sellOrder->filled_amount = bcadd($sellOrder->filled_amount, $tradeAmount, 8);

            // Mark orders as filled if completely filled
            if (bccomp($buyOrder->filled_amount, $buyOrder->amount, 8) === 0) {
                $buyOrder->markAsFilled();
            }
            if (bccomp($sellOrder->filled_amount, $sellOrder->amount, 8) === 0) {
                $sellOrder->markAsFilled();
            }

            $buyOrder->save();
            $sellOrder->save();

            DB::commit();

            // Broadcast the trade event
            broadcast(new OrderMatched($trade))->toOthers();

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}