<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::firstOrCreate(
            ['kode_pelanggan' => 'PLG-0001'],
            ['nama_pelanggan' => 'Budi Santoso']
        );

        Pelanggan::factory(15)->create();
    }
}