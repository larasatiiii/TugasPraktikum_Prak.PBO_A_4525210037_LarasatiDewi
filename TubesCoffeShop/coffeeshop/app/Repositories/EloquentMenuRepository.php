<?php

namespace App\Repositories;

use App\Contracts\MenuRepositoryInterface;
use App\Models\Menu;

class EloquentMenuRepository implements MenuRepositoryInterface
{
    public function cariById(int $id): ?Menu
    {
        return Menu::find($id);
    }

    public function kurangiStok(Menu $menu, int $jumlah): void
    {
        $menu->decrement('stok', $jumlah);
    }

    public function tambahStok(Menu $menu, int $jumlah): void
    {
        $menu->increment('stok', $jumlah);
    }
}