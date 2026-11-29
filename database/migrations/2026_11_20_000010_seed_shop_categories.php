<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private array $categories = [
        'Marcadores y resaltadores',
        'Post-its y notas adhesivas',
        'Miniagendas',
        'Lapiceros',
        'Separadores o marcadores de páginas',
        'Stickers',
        'Combos literarios',
    ];

    public function up(): void
    {
        foreach ($this->categories as $index => $name) {
            DB::table('shop_categories')->updateOrInsert(
                ['slug' => Str::slug($name, '-')],
                ['name' => $name, 'is_active' => true, 'sort_order' => $index, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('shop_categories')->whereIn('name', $this->categories)->delete();
    }
};
