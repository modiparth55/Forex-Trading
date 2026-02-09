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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('symbol', 10); // BTC, ETH, etc.
            $table->enum('side', ['buy', 'sell']);
            $table->decimal('price', 15, 2); // Price per unit in USD
            $table->decimal('amount', 20, 8); // Amount of the asset
            $table->decimal('filled_amount', 20, 8)->default(0); // Amount already filled
            $table->tinyInteger('status')->default(1); // 1=open, 2=filled, 3=cancelled
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            
            // Indexes for orderbook queries
            $table->index(['symbol', 'side', 'status', 'price']);
            $table->index(['user_id', 'status']);
            $table->index(['symbol', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};