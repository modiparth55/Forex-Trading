<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    /**
     * Get user's profile with balances
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Load user's assets
        $user->load('assets');
        
        // Format response with USD balance and asset balances
        $profile = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'usd_balance' => $user->balance,
            'assets' => $user->assets->map(function ($asset) {
                return [
                    'symbol' => $asset->symbol,
                    'amount' => $asset->amount,
                    'available_amount' => $asset->available_amount,
                    'locked_amount' => $asset->locked_amount,
                ];
            }),
        ];
        
        return response()->json($profile);
    }
}