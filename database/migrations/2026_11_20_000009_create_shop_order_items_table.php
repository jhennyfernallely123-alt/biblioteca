<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('shop_orders')->cascadeOnDelete();
            $table->string('buyable_type');
            $table->unsignedBigInteger('buyable_id');
            $table->string('name_snapshot');
            $table->unsignedInteger('unit_price_cop');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('subtotal_cop');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_order_items');
    }
};
