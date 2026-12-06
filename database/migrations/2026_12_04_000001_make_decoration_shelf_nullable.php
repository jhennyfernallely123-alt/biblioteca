<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decorations', function (Blueprint $table) {
            $table->dropForeign(['shelf_id']);
        });

        Schema::table('decorations', function (Blueprint $table) {
            $table->unsignedBigInteger('shelf_id')->nullable()->change();
            $table->foreign('shelf_id')->references('id')->on('shelves')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('decorations')->whereNull('shelf_id')->exists()) {
            throw new RuntimeException('Cannot restore a required shelf while inventory rows exist.');
        }

        Schema::table('decorations', function (Blueprint $table) {
            $table->dropForeign(['shelf_id']);
        });

        Schema::table('decorations', function (Blueprint $table) {
            $table->unsignedBigInteger('shelf_id')->nullable(false)->change();
            $table->foreign('shelf_id')->references('id')->on('shelves')->cascadeOnDelete();
        });
    }
};
