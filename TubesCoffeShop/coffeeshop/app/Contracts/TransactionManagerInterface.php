<?php

namespace App\Contracts;

use Closure;

interface TransactionManagerInterface
{
    public function jalankan(Closure $aksi): mixed;
}