<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_dapat_memesan_menu_dan_stok_berkurang(): void
    {
        $pelanggan = Pelanggan::factory()->create();
        $menu = Menu::factory()->create([
            'harga' => 20000,
            'stok'  => 10,
        ]);

        $response = $this->postJson('/api/pesanan/create', [
            'id_pelanggan'  => $pelanggan->id,
            'id_menu'       => $menu->id,
            'jumlah'        => 3,
            'tanggal_pesan' => '2026-12-05',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status'  => true,
                'message' => 'Pesanan berhasil dicatat',
            ]);

        $this->assertDatabaseHas('pesanan', [
            'id_pelanggan' => $pelanggan->id,
            'id_menu'      => $menu->id,
            'jumlah'       => 3,
            'total_harga'  => 60000,
            'status'       => 'diproses',
        ]);

        // Memastikan stok berkurang dari 10 menjadi 7
        $this->assertDatabaseHas('menu', [
            'id'   => $menu->id,
            'stok' => 7,
        ]);
    }

    public function test_gagal_memesan_jika_stok_menu_tidak_cukup(): void
    {
        $pelanggan = Pelanggan::factory()->create();
        $menu = Menu::factory()->create([
            'stok' => 2,
        ]);

        $response = $this->postJson('/api/pesanan/create', [
            'id_pelanggan'  => $pelanggan->id,
            'id_menu'       => $menu->id,
            'jumlah'        => 5,
            'tanggal_pesan' => '2026-12-05',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status'  => false,
                'message' => 'Stok menu tidak mencukupi',
            ]);

        $this->assertDatabaseCount('pesanan', 0);
    }

    public function test_membatalkan_pesanan_menambah_stok_kembali(): void
    {
        $pelanggan = Pelanggan::factory()->create();
        $menu = Menu::factory()->create([
            'harga' => 25000,
            'stok'  => 5,
        ]);

        $pesanan = Pesanan::create([
            'id_pelanggan'  => $pelanggan->id,
            'id_menu'       => $menu->id,
            'jumlah'        => 2,
            'total_harga'   => 50000,
            'tanggal_pesan' => '2026-12-05',
            'status'        => 'diproses',
        ]);

        $response = $this->patchJson("/api/pesanan/update/{$pesanan->id}", [
            'status' => 'dibatalkan',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status'  => true,
                'message' => 'Data pesanan berhasil diperbarui',
            ]);

        // Memastikan stok bertambah kembali dari 5 menjadi 7
        $this->assertDatabaseHas('menu', [
            'id'   => $menu->id,
            'stok' => 7,
        ]);
    }

    public function test_validasi_gagal_jika_pelanggan_atau_menu_tidak_ditemukan(): void
    {
        $response = $this->postJson('/api/pesanan/create', [
            'id_pelanggan'  => 999,
            'id_menu'       => 999,
            'jumlah'        => 1,
            'tanggal_pesan' => '2026-12-05',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['id_pelanggan', 'id_menu']);
    }
}