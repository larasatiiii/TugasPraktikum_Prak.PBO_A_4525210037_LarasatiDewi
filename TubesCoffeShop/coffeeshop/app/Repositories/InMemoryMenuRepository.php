<?php

namespace App\Repositories;

use App\Contracts\MenuRepositoryInterface;
use App\Models\Menu;

// Implementasi tanpa database, dipakai untuk unit test.
class InMemoryMenuRepository implements MenuRepositoryInterface
{
    /** @var array<int, Menu> */
    private array $data = [];

    /** @param list<Menu> $menu */
    public function __construct(array $menu = [])
    {
        foreach ($menu as $item) {
            $this->data[$item->id] = $item;
        }
    }

    public function cariById(int $id): ?Menu
    {
        return $this->data[$id] ?? null;
    }

    public function kurangiStok(Menu $menu, int $jumlah): void
    {
        $menu->stok -= $jumlah;
    }

    public function tambahStok(Menu $menu, int $jumlah): void
    {
        $menu->stok += $jumlah;
    }
}