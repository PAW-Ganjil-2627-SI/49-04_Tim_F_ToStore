<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('categories')->delete();
        
        \DB::table('categories')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Barang',
                'slug' => 'barang',
                'description' => 'cocok untuk muka',
                'is_active' => true,
                'created_at' => '2026-12-08 10:43:20',
                'updated_at' => '2026-12-08 10:43:20',
            ),
        ));
        
        
    }
}