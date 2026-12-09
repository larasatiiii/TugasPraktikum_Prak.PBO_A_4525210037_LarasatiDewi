<?php

namespace App\Exceptions;

class DataTidakDitemukanException extends CoffeeShopException
{
    public function __construct(
        public readonly string $entitas,
        public readonly int $id,
    ) {
        parent::__construct("{$entitas} dengan id {$id} tidak ditemukan");
    }

    public function statusHttp(): int
    {
        return 404;
    }

    public function dataKonteks(): array
    {
        return [
            'entitas' => $this->entitas,
            'id' => $this->id,
        ];
    }
}