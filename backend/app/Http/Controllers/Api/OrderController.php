<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderMatchingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    protected OrderMatchingService $matchingService;

    public function __construct(OrderMatchingService $matchingService)
    {
        $this->matchingService = $matchingService;
    }

    /**
     * Get orderbook for a symbol
     */
    public function index(Request $request): JsonResponse
    {
        $symbol = $request->query('symbol', 'BTC');
        
        // Get open buy orders sorted by price desc (highest first)
        $buyOrders = Order::open()
            ->buy()
            ->forSymbol($symbol)
            ->orderBy('price', 'desc')
            ->orderBy('created_at', 'asc')
            ->with('user:id,name')
            ->get();

        // Get open sell orders sorted by price asc (lowest first)
        $sellOrders = Order::open()
            ->sell()
            ->forSymbol($symbol)
            ->orderBy('price', 'asc')
            ->orderBy('created_at', 'asc')
            ->with('user:id,name')
            ->get();

        return response()->json([
            'symbol' => $symbol,
            'buy_orders' => $buyOrders,
            'sell_orders' => $sellOrders,
        ]);
    }

    /**
     * Create a new limit order
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'symbol' => 'required|string|in:BTC,ETH',
            'side' => 'required|string|in:buy,sell',
            'price' => 'required|numeric|min:0.01',
            'amount' => 'required|numeric|min:0.00000001',
        ]);

        $user = $request->user();
        $symbol = strtoupper($request->symbol);
        $side = $request->side;
        $price = number_format($request->price, 2, '.', '');
        $amount = number_format($request->amount, 8, '.', '');

        try {
            DB::beginTransaction();

            if ($side === 'buy') {
                $totalCost = bcmul($price, $amount, 2);
                
                if (!$user->hasSufficientBalance($totalCost)) {
                    throw ValidationException::withMessages([
                        'amount' => ['Insufficient USD balance. Required: $' . $totalCost],
                    ]);
                }

                // Deduct balance
                $user->deductBalance($totalCost);
            } else {
                // For sell orders, check if user has enough assets
                $asset = $user->getOrCreateAsset($symbol);
                
                if (bccomp($asset->available_amount, $amount, 8) < 0) {
                    throw ValidationException::withMessages([
                        'amount' => ['Insufficient ' . $symbol . ' balance. Available: ' . $asset->available_amount],
                    ]);
                }

                // Lock the asset amount
                $asset->lockAmount($amount);
            }

            // Create the order
            $order = $user->orders()->create([
                'symbol' => $symbol,
                'side' => $side,
                'price' => $price,
                'amount' => $amount,
                'status' => Order::STATUS_OPEN,
            ]);

            // Try to match the order
            $this->matchingService->matchOrder($order);

            DB::commit();

            // Reload order to get updated status
            $order->load('user:id,name');

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Cancel an order
     */
    public function cancel(Request $request, Order $order): JsonResponse
    {
        $user = $request->user();
        
        // Check if user owns the order
        if ($order->user_id !== $user->id) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Check if order can be cancelled
        if (!$order->isOpen()) {
            return response()->json(['error' => 'Order cannot be cancelled'], 400);
        }

        try {
            DB::beginTransaction();

            if ($order->side === 'buy') {
                // Refund locked USD
                $refundAmount = bcmul($order->price, $order->remaining_amount, 2);
                $user->addBalance($refundAmount);
            } else {
                // Unlock asset amount
                $asset = $user->getOrCreateAsset($order->symbol);
                $asset->unlockAmount($order->remaining_amount);
            }

            // Mark order as cancelled
            $order->markAsCancelled();

            DB::commit();

            return response()->json([
                'message' => 'Order cancelled successfully',
                'order' => $order,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get user's orders
     */
    public function userOrders(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $orders = $user->orders()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }
}