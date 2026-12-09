<?php

namespace App\Repositories;

use App\Contracts\PesananRepositoryInterface;
use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Collection;

// Implementasi tanpa database, dipakai untuk unit test.
class InMemoryPesananRepository implements PesananRepositoryInterface
{
    /** @var array<int, Pesanan> */
    private array $data = [];

    private int $urut = 0;

    public function semua(): Collection
    {
        return collect(array_values($this->data));
    }

    public function cariById(int $id): ?Pesanan
    {
        return $this->data[$id] ?? null;
    }

    public function simpan(array $data): Pesanan
    {
        $pesanan = new Pesanan($data);
        $pesanan->id = ++$this->urut;
        $this->data[$pesanan->id] = $pesanan;

        return $pesanan;
    }

    public function ubahStatus(Pesanan $pesanan, StatusPesanan $status): Pesanan
    {
        $pesanan->status = $status;

        return $pesanan;
    }

    public function hapus(Pesanan $pesanan): void
    {
        unset($this->data[$pesanan->id]);
    }
}