<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case Diproses = 'diproses';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Diproses => 'Sedang diproses',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /**
     * Status yang boleh dituju dari status ini.
     *
     * @return list<self>
     */
    public function statusTujuan(): array
    {
        return match ($this) {
            self::Diproses => [self::Selesai, self::Dibatalkan],
            self::Selesai, self::Dibatalkan => [],
        };
    }

    public function dapatBerpindahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->statusTujuan(), true);
    }

    // Pesanan yang belum dibatalkan masih memegang stok, jadi stok
    // dikembalikan saat pesanan seperti itu dihapus.
    public function mengembalikanStokSaatDihapus(): bool
    {
        return $this !== self::Dibatalkan;
    }
}