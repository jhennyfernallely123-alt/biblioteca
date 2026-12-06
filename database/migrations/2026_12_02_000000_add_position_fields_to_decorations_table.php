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
            $table->unsignedInteger('band')->default(0)->after('sort');
            $table->decimal('x', 5, 2)->default(50)->after('band');
            $table->decimal('scale', 4, 2)->default(1)->after('x');
            $table->unsignedInteger('z_index')->default(0)->after('scale');
        });

        $books = DB::table('books')
            ->select('id', 'band', 'band_position')
            ->get()
            ->keyBy('id');

        $decorations = DB::table('decorations')->orderBy('id')->get();

        foreach ($decorations as $index => $decoration) {
            $anchor = $decoration->after_book_id ? $books->get($decoration->after_book_id) : null;
            $band = (int) ($anchor->band ?? 0);
            $x = $anchor
                ? min(90, 24 + ((int) ($anchor->band_position ?? 0) * 14) + ((int) $decoration->sort * 6))
                : 82;

            DB::table('decorations')->where('id', $decoration->id)->update([
                'band' => $band,
                'x' => $x,
                'scale' => 1,
                'z_index' => $index + 1,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('decorations', function (Blueprint $table) {
            $table->dropColumn(['band', 'x', 'scale', 'z_index']);
        });
    }
};
