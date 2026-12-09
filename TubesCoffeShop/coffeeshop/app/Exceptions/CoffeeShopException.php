<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

abstract class CoffeeShopException extends RuntimeException
{
    abstract public function statusHttp(): int;

    /**
     * Data tambahan yang dibawa exception.
     *
     * @return array<string, mixed>
     */
    abstract public function dataKonteks(): array;

    // Laravel otomatis memakai method render() ini untuk membuat respons.
    public function render(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $this->getMessage(),
            'data' => $this->dataKonteks(),
        ], $this->statusHttp());
    }
}