<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('products')->delete();
        
        \DB::table('products')->insert(array (
            0 => 
            array (
                'id' => 1,
                'category_id' => 1,
                'brand_id' => 1,
                'name' => 'Tisu',
                'slug' => 'tisu-ixevtp',
                'sku' => 'TST-102',
                'description' => 'bagus untuk muka',
                'price' => '15000.00',
                'weight' => 0,
                'length' => '0.00',
                'width' => '0.00',
                'height' => '0.00',
                'status' => 'active',
                'created_at' => '2026-12-08 10:44:35',
                'updated_at' => '2026-12-08 10:44:35',
            ),
        ));
        
        
    }
}