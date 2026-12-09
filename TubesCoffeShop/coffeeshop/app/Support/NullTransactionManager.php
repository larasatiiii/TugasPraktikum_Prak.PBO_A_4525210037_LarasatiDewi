<?php

namespace App\Support;

use App\Contracts\TransactionManagerInterface;
use Closure;

// Tanpa transaksi, dipakai untuk unit test.
class NullTransactionManager implements TransactionManagerInterface
{
    public function jalankan(Closure $aksi): mixed
    {
        return $aksi();
    }
}