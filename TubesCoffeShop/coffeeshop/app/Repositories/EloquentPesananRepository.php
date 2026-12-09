<?php

namespace App\Repositories;

use App\Contracts\PesananRepositoryInterface;
use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Collection;

class EloquentPesananRepository implements PesananRepositoryInterface
{
    public function semua(): Collection
    {
        return Pesanan::with(['pelanggan', 'menu'])->latest()->get();
    }

    public function cariById(int $id): ?Pesanan
    {
        return Pesanan::with(['pelanggan', 'menu'])->find($id);
    }

    public function simpan(array $data): Pesanan
    {
        return Pesanan::create($data)->load(['pelanggan', 'menu']);
    }

    public function ubahStatus(Pesanan $pesanan, StatusPesanan $status): Pesanan
    {
        $pesanan->update(['status' => $status]);

        return $pesanan->load(['pelanggan', 'menu']);
    }

    public function hapus(Pesanan $pesanan): void
    {
        $pesanan->delete();
    }
}