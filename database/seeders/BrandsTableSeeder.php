<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BrandsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('brands')->delete();
        
        \DB::table('brands')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Tissue',
                'slug' => 'Paseo',
                'description' => 'tisu murah putih',
                'logo' => 'Daun',
                'is_active' => true,
                'created_at' => '2026-12-08 10:41:16',
                'updated_at' => '2026-12-08 10:41:16',
            ),
        ));
        
        
    }
}