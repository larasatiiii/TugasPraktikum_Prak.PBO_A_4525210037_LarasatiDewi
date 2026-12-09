<?php

namespace App\Support;

use App\Contracts\TransactionManagerInterface;
use Closure;
use Illuminate\Support\Facades\DB;

class DatabaseTransactionManager implements TransactionManagerInterface
{
    public function jalankan(Closure $aksi): mixed
    {
        return DB::transaction($aksi);
    }
}