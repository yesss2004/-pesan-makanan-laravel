<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tanpa kategori, admin tidak bisa menambahkan menu sama sekali.
     */
    public function up(): void
    {
        foreach (['makanan' => 'Makanan', 'minuman' => 'Minuman', 'snack' => 'Snack'] as $slug => $name) {
            DB::table('categories')->insertOrIgnore([
                'name' => $name,
                'slug' => $slug,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Kategori dibiarkan: menghapusnya juga menghapus menu di dalamnya.
    }
};
