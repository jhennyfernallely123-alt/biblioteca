<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->unsignedBigInteger('shelf_id')->nullable()->change();
            $table->boolean('is_universe_only')->default(false)->after('shelf_id');
            $table->foreignId('source_book_id')
                ->nullable()
                ->after('is_universe_only')
                ->constrained('books')
                ->nullOnDelete();
        });

        $universeBookIds = DB::table('literary_universe_book')
            ->pluck('book_id')
            ->unique()
            ->values()
            ->all();

        if ($universeBookIds !== []) {
            DB::table('books')
                ->whereIn('id', $universeBookIds)
                ->update([
                    'shelf_id' => null,
                    'is_universe_only' => true,
                ]);
        }
    }

    public function down(): void
    {
        $universeBooks = DB::table('books')
            ->where('is_universe_only', true)
            ->get(['id', 'cover_path']);

        foreach ($universeBooks as $book) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
        }

        if ($universeBooks->isNotEmpty()) {
            DB::table('books')->whereIn('id', $universeBooks->pluck('id'))->delete();
        }

        Schema::table('books', function (Blueprint $table) {
            $table->dropConstrainedForeignId('source_book_id');
            $table->dropColumn('is_universe_only');
            $table->unsignedBigInteger('shelf_id')->nullable(false)->change();
        });
    }
};
