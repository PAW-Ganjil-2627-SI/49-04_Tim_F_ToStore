<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'cust@test.com'],
            [
                'name' => 'customer',
                'password' => Hash::make('123456789'),
                'role' => 'customer',
            ]
        );

        $this->call([
            CategoriesTableSeeder::class,
            BrandsTableSeeder::class,
            EkspedisisTableSeeder::class,
            ProductsTableSeeder::class,
            ProductVariantsTableSeeder::class,
            ProductImagesTableSeeder::class,
            VoucherSeeder::class,
            AlamatPengirimanSeeder::class,
        ]);

        foreach ([
            'categories',
            'brands',
            'ekspedisis',
            'products',
            'product_variants',
            'product_images',
            'vouchers'
        ] as $t) {
            DB::statement("SELECT setval(pg_get_serial_sequence('$t', 'id'), COALESCE((SELECT MAX(id) FROM $t), 0) + 1, false)");
        }
    }
}
