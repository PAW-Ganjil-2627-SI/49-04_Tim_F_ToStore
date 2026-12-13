<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $vouchers = [
            [
                'kode' => 'HEMAT10',
                'persen' => 10,
                'min_belanja' => 50000,
                'aktif' => true,
            ],
            [
                'kode' => 'HEMAT20',
                'persen' => 20,
                'min_belanja' => 100000,
                'aktif' => true,
            ],
            [
                'kode' => 'NEWUSER',
                'persen' => 15,
                'min_belanja' => 75000,
                'aktif' => true,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::updateOrCreate(
                ['kode' => $voucher['kode']],
                $voucher
            );
        }
    }
}
