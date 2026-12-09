<?php

namespace App\Contracts;

use App\Models\Menu;

interface MenuRepositoryInterface
{
    public function cariById(int $id): ?Menu;

    public function kurangiStok(Menu $menu, int $jumlah): void;

    public function tambahStok(Menu $menu, int $jumlah): void;
}