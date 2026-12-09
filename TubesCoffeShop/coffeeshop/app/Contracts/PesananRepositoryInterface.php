<?php

namespace App\Contracts;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Collection;

interface PesananRepositoryInterface
{
    /** @return Collection<int, Pesanan> */
    public function semua(): Collection;

    public function cariById(int $id): ?Pesanan;

    /** @param array<string, mixed> $data */
    public function simpan(array $data): Pesanan;

    public function ubahStatus(Pesanan $pesanan, StatusPesanan $status): Pesanan;

    public function hapus(Pesanan $pesanan): void;
}