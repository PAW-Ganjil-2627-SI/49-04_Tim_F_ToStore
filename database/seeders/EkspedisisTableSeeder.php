<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EkspedisisTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('ekspedisis')->delete();
        
        \DB::table('ekspedisis')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama_ekspedisi' => 'SiCepat',
                'layanan' => 'Reguler',
                'zona' => 'Jawa',
                'tarif' => 15000,
                'estimasi' => '3 hari',
                'created_at' => '2026-12-08 02:34:06',
                'updated_at' => '2026-12-08 02:34:06',
            ),
        ));
        
        
    }
}