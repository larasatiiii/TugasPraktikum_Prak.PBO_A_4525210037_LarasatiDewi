<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    protected $model = Menu::class;

    // Nomor terakhir yang sudah dipakai seeder manual (MNU-0005)
    private static int $urut = 5;

    // Indeks daftar menu yang sedang dipakai
    private static int $indeks = 0;

    private static array $daftar = [
        ['Americano', 'kopi'],
        ['Cappuccino', 'kopi'],
        ['Flat White', 'kopi'],
        ['Mocha', 'kopi'],
        ['Caramel Macchiato', 'kopi'],
        ['Vanilla Latte', 'kopi'],
        ['Chocolate', 'non-kopi'],
        ['Thai Tea', 'non-kopi'],
        ['Red Velvet Latte', 'non-kopi'],
        ['Banana Bread', 'makanan'],
        ['Cheese Cake', 'makanan'],
        ['Donut', 'makanan'],
    ];

    public function definition(): array
    {
        [$nama, $kategori] = self::$daftar[self::$indeks % count(self::$daftar)];

        self::$indeks++;
        self::$urut++;

        return [
            'kode_menu' => 'MNU-' . str_pad(self::$urut, 4, '0', STR_PAD_LEFT),
            'nama_menu' => $nama,
            'kategori'  => $kategori,
            'harga'     => $this->faker->randomElement([15000, 18000, 22000, 25000, 28000]),
            'stok'      => $this->faker->numberBetween(5, 50),
        ];
    }
}