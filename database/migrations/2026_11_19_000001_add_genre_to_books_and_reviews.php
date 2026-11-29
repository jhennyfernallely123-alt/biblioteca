<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('genre', 64)->nullable()->after('author');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->string('book_genre', 64)->nullable()->after('book_author');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('genre');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn('book_genre');
        });
    }
};
