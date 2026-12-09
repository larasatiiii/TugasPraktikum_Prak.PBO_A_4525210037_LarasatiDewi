<?php

namespace Tests\Unit;

use App\Enums\StatusPesanan;
use PHPUnit\Framework\TestCase;

class StatusPesananTest extends TestCase
{
    public function test_diproses_dapat_berpindah_ke_selesai_dan_dibatalkan(): void
    {
        $this->assertTrue(StatusPesanan::Diproses->dapatBerpindahKe(StatusPesanan::Selesai));
        $this->assertTrue(StatusPesanan::Diproses->dapatBerpindahKe(StatusPesanan::Dibatalkan));
    }

    public function test_selesai_dan_dibatalkan_tidak_dapat_berpindah_ke_status_lain(): void
    {
        foreach ([StatusPesanan::Selesai, StatusPesanan::Dibatalkan] as $status) {
            foreach (StatusPesanan::cases() as $tujuan) {
                $this->assertFalse($status->dapatBerpindahKe($tujuan));
            }
        }
    }

    public function test_status_diproses_tidak_dapat_berpindah_ke_dirinya_sendiri(): void
    {
        $this->assertFalse(StatusPesanan::Diproses->dapatBerpindahKe(StatusPesanan::Diproses));
    }

    public function test_hanya_status_dibatalkan_yang_tidak_mengembalikan_stok_saat_dihapus(): void
    {
        $this->assertTrue(StatusPesanan::Diproses->mengembalikanStokSaatDihapus());
        $this->assertTrue(StatusPesanan::Selesai->mengembalikanStokSaatDihapus());
        $this->assertFalse(StatusPesanan::Dibatalkan->mengembalikanStokSaatDihapus());
    }
}