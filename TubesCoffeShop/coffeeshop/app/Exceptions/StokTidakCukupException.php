<?php

namespace App\Exceptions;

class StokTidakCukupException extends CoffeeShopException
{
    public function __construct(
        public readonly string $namaMenu,
        public readonly int $stokTersedia,
        public readonly int $jumlahDiminta,
    ) {
        parent::__construct('Stok menu tidak mencukupi');
    }

    public function statusHttp(): int
    {
        return 422;
    }

    public function dataKonteks(): array
    {
        return [
            'menu' => $this->namaMenu,
            'stok_tersedia' => $this->stokTersedia,
            'jumlah_diminta' => $this->jumlahDiminta,
        ];
    }
}