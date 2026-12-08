<?php

namespace Database\Factories;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PelangganFactory extends Factory
{
    protected $model = Pelanggan::class;

    // Nomor terakhir yang sudah dipakai seeder manual (PLG-0001)
    private static int $urut = 1;

    // Indeks daftar nama yang sedang dipakai
    private static int $indeks = 0;

    private static array $daftarNama = [
        'Siti Rahmawati',
        'Agus Prasetyo',
        'Dewi Lestari',
        'Rizky Ramadhan',
        'Putri Maharani',
        'Fajar Nugroho',
        'Nadia Safitri',
        'Bayu Setiawan',
        'Annisa Putri',
        'Dimas Saputra',
        'Rina Wulandari',
        'Eko Hermawan',
        'Salsabila Zahra',
        'Hendra Gunawan',
        'Mega Kartika',
    ];

    public function definition(): array
    {
        $nama = self::$daftarNama[self::$indeks % count(self::$daftarNama)];

        self::$indeks++;
        self::$urut++;

        return [
            'kode_pelanggan' => 'PLG-' . str_pad(self::$urut, 4, '0', STR_PAD_LEFT),
            'nama_pelanggan' => $nama,
        ];
    }
}