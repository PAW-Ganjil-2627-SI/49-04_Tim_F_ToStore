<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'naili@admin.com'],
            [
                'name' => 'Naili',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'cust@test.com'],
            [
                'name' => 'customer',
                'password' => Hash::make('123456789'),
                'role' => 'customer',
            ]
        );

        $this->call(CategoriesTableSeeder::class);
        $this->call(BrandsTableSeeder::class);
        $this->call(EkspedisisTableSeeder::class);
        $this->call(ProductsTableSeeder::class);
        $this->call(ProductVariantsTableSeeder::class);
        $this->call(ProductImagesTableSeeder::class);
        $this->call(VoucherSeeder::class);

        foreach (['categories', 'brands', 'ekspedisis', 'products', 'product_variants', 'product_images', 'vouchers'] as $t) {
            DB::statement("SELECT setval(pg_get_serial_sequence('$t', 'id'), COALESCE((SELECT MAX(id) FROM $t), 0) + 1, false)");
        }
    }
}
