<?php

namespace App\Services;

use App\Contracts\MenuRepositoryInterface;
use App\Contracts\PesananRepositoryInterface;
use App\Contracts\TransactionManagerInterface;
use App\Enums\StatusPesanan;
use App\Exceptions\DataTidakDitemukanException;
use App\Exceptions\StatusPesananTidakValidException;
use App\Exceptions\StokTidakCukupException;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Support\Collection;

class PesananService
{
    public function __construct(
        private readonly MenuRepositoryInterface $menuRepository,
        private readonly PesananRepositoryInterface $pesananRepository,
        private readonly TransactionManagerInterface $transaksi,
    ) {
    }

    /** @return Collection<int, Pesanan> */
    public function semua(): Collection
    {
        return $this->pesananRepository->semua();
    }

    public function buatPesanan(
        int $idPelanggan,
        int $idMenu,
        int $jumlah,
        string $tanggalPesan,
    ): Pesanan {
        $menu = $this->ambilMenu($idMenu);

        if ($menu->stok < $jumlah) {
            throw new StokTidakCukupException($menu->nama_menu, $menu->stok, $jumlah);
        }

        return $this->transaksi->jalankan(function () use ($idPelanggan, $menu, $jumlah, $tanggalPesan) {
            $this->menuRepository->kurangiStok($menu, $jumlah);

            return $this->pesananRepository->simpan([
                'id_pelanggan' => $idPelanggan,
                'id_menu' => $menu->id,
                'jumlah' => $jumlah,
                'total_harga' => $menu->harga * $jumlah,
                'tanggal_pesan' => $tanggalPesan,
                'status' => StatusPesanan::Diproses,
            ]);
        });
    }

    public function ubahStatus(int $id, StatusPesanan $statusBaru): Pesanan
    {
        $pesanan = $this->ambilPesanan($id);
        $statusLama = $pesanan->status;

        if (! $statusLama->dapatBerpindahKe($statusBaru)) {
            throw new StatusPesananTidakValidException($statusLama, $statusBaru);
        }

        return $this->transaksi->jalankan(function () use ($pesanan, $statusBaru) {
            // Stok dikembalikan otomatis saat pesanan dibatalkan.
            if ($statusBaru === StatusPesanan::Dibatalkan) {
                $menu = $this->ambilMenu($pesanan->id_menu);
                $this->menuRepository->tambahStok($menu, $pesanan->jumlah);
            }

            return $this->pesananRepository->ubahStatus($pesanan, $statusBaru);
        });
    }

    public function hapus(int $id): void
    {
        $pesanan = $this->ambilPesanan($id);

        $this->transaksi->jalankan(function () use ($pesanan) {
            if ($pesanan->status->mengembalikanStokSaatDihapus()) {
                $menu = $this->ambilMenu($pesanan->id_menu);
                $this->menuRepository->tambahStok($menu, $pesanan->jumlah);
            }

            $this->pesananRepository->hapus($pesanan);
        });
    }

    private function ambilMenu(int $id): Menu
    {
        return $this->menuRepository->cariById($id)
            ?? throw new DataTidakDitemukanException('Menu', $id);
    }

    private function ambilPesanan(int $id): Pesanan
    {
        return $this->pesananRepository->cariById($id)
            ?? throw new DataTidakDitemukanException('Pesanan', $id);
    }
}