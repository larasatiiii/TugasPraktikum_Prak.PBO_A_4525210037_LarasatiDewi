<?php

namespace Tests\Unit;

use App\Enums\StatusPesanan;
use App\Exceptions\DataTidakDitemukanException;
use App\Exceptions\StatusPesananTidakValidException;
use App\Exceptions\StokTidakCukupException;
use App\Models\Menu;
use App\Repositories\InMemoryMenuRepository;
use App\Repositories\InMemoryPesananRepository;
use App\Services\PesananService;
use App\Support\NullTransactionManager;
use Tests\TestCase;

class PesananServiceTest extends TestCase
{
    private InMemoryMenuRepository $menuRepo;
    private InMemoryPesananRepository $pesananRepo;
    private PesananService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->menuRepo = new InMemoryMenuRepository([
            $this->buatMenu(id: 1, stok: 10, harga: 20000),
        ]);
        $this->pesananRepo = new InMemoryPesananRepository();
        $this->service = new PesananService(
            $this->menuRepo,
            $this->pesananRepo,
            new NullTransactionManager(),
        );
    }

    private function buatMenu(int $id, int $stok, int $harga): Menu
    {
        $menu = new Menu([
            'kode_menu' => 'MNU-000' . $id,
            'nama_menu' => 'Espresso',
            'kategori'  => 'kopi',
            'harga'     => $harga,
            'stok'      => $stok,
        ]);
        $menu->id = $id;

        return $menu;
    }

    public function test_buat_pesanan_mengurangi_stok_dan_menghitung_total(): void
    {
        $pesanan = $this->service->buatPesanan(1, 1, 3, '2026-12-08');

        $this->assertSame(60000, $pesanan->total_harga);
        $this->assertSame(StatusPesanan::Diproses, $pesanan->status);
        $this->assertSame(7, $this->menuRepo->cariById(1)->stok);
    }

    public function test_buat_pesanan_gagal_jika_stok_tidak_cukup_dan_exception_membawa_data(): void
    {
        try {
            $this->service->buatPesanan(1, 1, 99, '2026-12-08');
            $this->fail('StokTidakCukupException seharusnya dilempar.');
        } catch (StokTidakCukupException $e) {
            $this->assertSame('Espresso', $e->namaMenu);
            $this->assertSame(10, $e->stokTersedia);
            $this->assertSame(99, $e->jumlahDiminta);
            $this->assertSame(422, $e->statusHttp());
        }

        $this->assertSame(10, $this->menuRepo->cariById(1)->stok);
        $this->assertCount(0, $this->service->semua());
    }

    public function test_buat_pesanan_gagal_jika_menu_tidak_ditemukan(): void
    {
        try {
            $this->service->buatPesanan(1, 999, 1, '2026-12-08');
            $this->fail('DataTidakDitemukanException seharusnya dilempar.');
        } catch (DataTidakDitemukanException $e) {
            $this->assertSame('Menu', $e->entitas);
            $this->assertSame(999, $e->id);
            $this->assertSame(404, $e->statusHttp());
        }
    }

    public function test_membatalkan_pesanan_mengembalikan_stok(): void
    {
        $pesanan = $this->service->buatPesanan(1, 1, 3, '2026-12-08');

        $hasil = $this->service->ubahStatus($pesanan->id, StatusPesanan::Dibatalkan);

        $this->assertSame(StatusPesanan::Dibatalkan, $hasil->status);
        $this->assertSame(10, $this->menuRepo->cariById(1)->stok);
    }

    public function test_menyelesaikan_pesanan_tidak_mengubah_stok(): void
    {
        $pesanan = $this->service->buatPesanan(1, 1, 3, '2026-12-08');

        $this->service->ubahStatus($pesanan->id, StatusPesanan::Selesai);

        $this->assertSame(7, $this->menuRepo->cariById(1)->stok);
    }

    public function test_ubah_status_tidak_valid_melempar_exception_dengan_data(): void
    {
        $pesanan = $this->service->buatPesanan(1, 1, 3, '2026-12-08');
        $this->service->ubahStatus($pesanan->id, StatusPesanan::Selesai);

        try {
            $this->service->ubahStatus($pesanan->id, StatusPesanan::Dibatalkan);
            $this->fail('StatusPesananTidakValidException seharusnya dilempar.');
        } catch (StatusPesananTidakValidException $e) {
            $this->assertSame(StatusPesanan::Selesai, $e->dari);
            $this->assertSame(StatusPesanan::Dibatalkan, $e->ke);
        }

        $this->assertSame(7, $this->menuRepo->cariById(1)->stok);
    }

    public function test_hapus_pesanan_diproses_mengembalikan_stok(): void
    {
        $pesanan = $this->service->buatPesanan(1, 1, 3, '2026-12-08');

        $this->service->hapus($pesanan->id);

        $this->assertSame(10, $this->menuRepo->cariById(1)->stok);
        $this->expectException(DataTidakDitemukanException::class);
        $this->service->cari($pesanan->id);
    }

    public function test_hapus_pesanan_yang_sudah_dibatalkan_tidak_menambah_stok_lagi(): void
    {
        $pesanan = $this->service->buatPesanan(1, 1, 3, '2026-12-08');
        $this->service->ubahStatus($pesanan->id, StatusPesanan::Dibatalkan);

        $this->service->hapus($pesanan->id);

        $this->assertSame(10, $this->menuRepo->cariById(1)->stok);
    }
}