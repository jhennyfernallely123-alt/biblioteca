<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->string('delivery_address', 500)->after('total_cop');
            $table->string('delivery_phone', 30)->after('delivery_address');
            $table->string('payment_method')->default('contra_entrega')->after('delivery_phone');
            $table->dropColumn('notes');
        });
    }

    public function down(): void
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('total_cop');
            $table->dropColumn(['delivery_address', 'delivery_phone', 'payment_method']);
        });
    }
};
