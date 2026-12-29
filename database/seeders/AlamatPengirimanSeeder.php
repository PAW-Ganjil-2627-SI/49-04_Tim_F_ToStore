<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AlamatPengiriman;
use Illuminate\Database\Seeder;

class AlamatPengirimanSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'email' => 'cust@test.com',
                'alamat' => [
                    [
                        'label' => 'Rumah',
                        'nama_penerima' => 'Customer',
                        'telepon_penerima' => '081234567890',
                        'alamat_lengkap' => 'Jl. Contoh No. 10',
                        'kota' => 'Bandung',
                        'provinsi' => 'Jawa Barat',
                        'kode_pos' => '40123',
                        'is_default' => true,
                    ],
                    [
                        'label' => 'Kampus',
                        'nama_penerima' => 'Customer',
                        'telepon_penerima' => '081234567890',
                        'alamat_lengkap' => 'Jl. Kampus No. 1',
                        'kota' => 'Bandung',
                        'provinsi' => 'Jawa Barat',
                        'kode_pos' => '40123',
                        'is_default' => false,
                    ],
                ],
            ],
            [
                'email' => 'cus@custum.com',
                'alamat' => [
                    [
                        'label' => 'Rumah',
                        'nama_penerima' => 'tes',
                        'telepon_penerima' => '0986543123456',
                        'alamat_lengkap' => 'Jl. Contoh No. 20',
                        'kota' => 'Bogor',
                        'provinsi' => 'Jawa Barat',
                        'kode_pos' => '16111',
                        'is_default' => true,
                    ],
                    [
                        'label' => 'Kantor',
                        'nama_penerima' => 'tes',
                        'telepon_penerima' => '0986543123456',
                        'alamat_lengkap' => 'Jl. Kantor No. 5',
                        'kota' => 'Bogor',
                        'provinsi' => 'Jawa Barat',
                        'kode_pos' => '16112',
                        'is_default' => false,
                    ],
                ],
            ],
        ];

        foreach ($customers as $data) {
            $customer = User::where('email', $data['email'])->first();

            if (!$customer) {
                continue;
            }

            AlamatPengiriman::where('user_id', $customer->id)
                ->update(['is_default' => false]);

            foreach ($data['alamat'] as $alamat) {
                AlamatPengiriman::updateOrCreate(
                    [
                        'user_id' => $customer->id,
                        'label' => $alamat['label'],
                    ],
                    $alamat
                );
            }
        }
    }
}
