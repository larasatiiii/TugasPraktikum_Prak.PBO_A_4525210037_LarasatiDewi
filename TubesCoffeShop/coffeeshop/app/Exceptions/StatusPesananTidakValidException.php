<?php

namespace App\Exceptions;

use App\Enums\StatusPesanan;

class StatusPesananTidakValidException extends CoffeeShopException
{
    public function __construct(
        public readonly StatusPesanan $dari,
        public readonly StatusPesanan $ke,
    ) {
        parent::__construct(
            "Status pesanan tidak dapat diubah dari {$dari->value} ke {$ke->value}"
        );
    }

    public function statusHttp(): int
    {
        return 422;
    }

    public function dataKonteks(): array
    {
        return [
            'dari' => $this->dari->value,
            'ke' => $this->ke->value,
        ];
    }
}