<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users (idempotent)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        $admin->forceFill(['is_admin' => true])->save();

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'User', 'password' => Hash::make('password')]
        );

        // Categories
        $categories = [
            ['name' => 'Makanan', 'slug' => 'makanan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Minuman', 'slug' => 'minuman', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Snack', 'slug' => 'snack', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('categories')->insertOrIgnore($categories);

        $makananId = DB::table('categories')->where('slug', 'makanan')->value('id');
        $minumanId = DB::table('categories')->where('slug', 'minuman')->value('id');
        $snackId = DB::table('categories')->where('slug', 'snack')->value('id');

        // Menus
        $menus = [
            [
                'category_id' => $makananId,
                'name' => 'Nasi Goreng Signature',
                'description' => 'Nasi goreng rempah pilihan dengan telur mata sapi, acar segar, dan kerupuk renyah.',
                'price' => 28000,
                'image' => null,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $makananId,
                'name' => 'Mie Ayam Jamur',
                'description' => 'Mie kenyal dengan ayam berbumbu lembut, jamur tumis, dan pangsit gurih.',
                'price' => 24000,
                'image' => null,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $makananId,
                'name' => 'Ayam Sambal Matah',
                'description' => 'Ayam goreng krispi disiram sambal matah segar dengan aroma jeruk limau.',
                'price' => 32000,
                'image' => null,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $minumanId,
                'name' => 'Es Teh Leci',
                'description' => 'Teh hitam dingin dengan manis leci yang ringan dan menyegarkan.',
                'price' => 15000,
                'image' => null,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $minumanId,
                'name' => 'Jus Jeruk Segar',
                'description' => 'Perasan jeruk asli dengan rasa manis-asam seimbang, disajikan dingin.',
                'price' => 18000,
                'image' => null,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => $snackId,
                'name' => 'Kentang Goreng Truffle',
                'description' => 'Kentang goreng renyah dengan taburan bumbu gurih dan saus spesial.',
                'price' => 22000,
                'image' => null,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        if (DB::table('menus')->doesntExist()) {
            DB::table('menus')->insert($menus);
        }

        // Sample order
        if (DB::table('orders')->exists()) {
            return;
        }

        $nasiGoreng = DB::table('menus')->where('name', 'Nasi Goreng Signature')->first();
        $esTeh = DB::table('menus')->where('name', 'Es Teh Leci')->first();

        $orderId = DB::table('orders')->insertGetId([
            'order_code' => 'ORD-' . strtoupper(Str::random(6)),
            'customer_name' => 'Budi Santoso',
            'phone' => '081234567890',
            'address_or_table' => 'Meja 5',
            'payment_method' => 'COD',
            'total_price' => ($nasiGoreng->price * 2) + ($esTeh->price * 1),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('order_items')->insert([
            [
                'order_id' => $orderId,
                'menu_id' => $nasiGoreng->id,
                'quantity' => 2,
                'price_at_time' => $nasiGoreng->price,
                'notes' => 'Pedas sedang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => $orderId,
                'menu_id' => $esTeh->id,
                'quantity' => 1,
                'price_at_time' => $esTeh->price,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

