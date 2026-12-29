<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EkspedisisTableSeeder extends Seeder
{
    public function run(): void
    {
        $dataEkspedisi = [
            [
                'nama_ekspedisi' => 'SiCepat',
                'layanan' => 'Reguler',
                'zona' => 'Jawa',
                'tarif' => 15000,
                'estimasi' => '3 hari',
            ],
            [
                'nama_ekspedisi' => 'J&T',
                'layanan' => 'Express',
                'zona' => 'Jawa',
                'tarif' => 18000,
                'estimasi' => '2 hari',
            ],
            [
                'nama_ekspedisi' => 'JNE',
                'layanan' => 'Reguler',
                'zona' => 'Bali',
                'tarif' => 25000,
                'estimasi' => '4 hari',
            ],
            [
                'nama_ekspedisi' => 'AnterAja',
                'layanan' => 'Reguler',
                'zona' => 'Luar Jawa',
                'tarif' => 30000,
                'estimasi' => '5 hari',
            ],
            [
                'nama_ekspedisi' => 'Ninja Xpress',
                'layanan' => 'Express',
                'zona' => 'Jawa',
                'tarif' => 22000,
                'estimasi' => '1 hari',
            ],
        ];

        foreach ($dataEkspedisi as $data) {
            DB::table('ekspedisis')->updateOrInsert(
                [
                    'nama_ekspedisi' => $data['nama_ekspedisi'],
                    'layanan' => $data['layanan'],
                    'zona' => $data['zona'],
                ],
                array_merge($data, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
