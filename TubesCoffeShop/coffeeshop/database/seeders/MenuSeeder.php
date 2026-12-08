<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarMenu = [
            ['kode_menu' => 'MNU-0001', 'nama_menu' => 'Espresso',      'kategori' => 'kopi',     'harga' => 18000, 'stok' => 30],
            ['kode_menu' => 'MNU-0002', 'nama_menu' => 'Cafe Latte',    'kategori' => 'kopi',     'harga' => 25000, 'stok' => 30],
            ['kode_menu' => 'MNU-0003', 'nama_menu' => 'Kopi Susu Aren','kategori' => 'kopi',     'harga' => 22000, 'stok' => 40],
            ['kode_menu' => 'MNU-0004', 'nama_menu' => 'Matcha Latte',  'kategori' => 'non-kopi', 'harga' => 27000, 'stok' => 20],
            ['kode_menu' => 'MNU-0005', 'nama_menu' => 'Croissant',     'kategori' => 'makanan',  'harga' => 20000, 'stok' => 15],
        ];

        foreach ($daftarMenu as $item) {
            Menu::firstOrCreate(
                ['kode_menu' => $item['kode_menu']],
                $item
            );
        }

        Menu::factory(10)->create();
    }
}