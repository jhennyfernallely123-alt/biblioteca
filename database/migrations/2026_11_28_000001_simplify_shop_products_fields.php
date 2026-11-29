<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shop_products')
            ->whereNull('description')
            ->orWhere('description', '')
            ->update(['description' => DB::raw('short_description')]);

        Schema::table('shop_products', function (Blueprint $table) {
            $table->dropColumn(['short_description', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->string('short_description')->nullable()->after('slug');
            $table->unsignedInteger('sort_order')->default(0)->after('is_featured');
        });
    }
};
