<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('shop_carts')->cascadeOnDelete();
            $table->string('buyable_type');
            $table->unsignedBigInteger('buyable_id');
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['cart_id', 'buyable_type', 'buyable_id']);
            $table->index(['buyable_type', 'buyable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_cart_items');
    }
};
