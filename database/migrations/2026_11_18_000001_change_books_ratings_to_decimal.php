<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            foreach (['rating', 'spice_rating', 'heart_rating', 'drop_rating', 'crystal_rating'] as $column) {
                $table->decimal($column, 2, 1)->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            foreach (['rating', 'spice_rating', 'heart_rating', 'drop_rating', 'crystal_rating'] as $column) {
                $table->unsignedTinyInteger($column)->nullable()->change();
            }
        });
    }
};
