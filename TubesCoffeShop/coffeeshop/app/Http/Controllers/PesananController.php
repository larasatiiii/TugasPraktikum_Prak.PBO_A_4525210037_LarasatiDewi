<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(): JsonResponse
    {
        $pesanan = Pesanan::with(['pelanggan', 'menu'])->latest()->get();

        return response()->json([
            'status' => true,
            'data'   => $pesanan,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_pelanggan'  => 'required|exists:pelanggan,id',
            'id_menu'       => 'required|exists:menu,id',
            'jumlah'        => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date',
        ]);

        $menu = Menu::findOrFail($validated['id_menu']);

        if ($menu->stok < $validated['jumlah']) {
            return response()->json([
                'status'  => false,
                'message' => 'Stok menu tidak mencukupi',
            ], 422);
        }

        $pesanan = DB::transaction(function () use ($validated, $menu) {
            $menu->decrement('stok', $validated['jumlah']);

            return Pesanan::create([
                ...$validated,
                'total_harga' => $menu->harga * $validated['jumlah'],
                'status'      => 'diproses',
            ]);
        });

        return response()->json([
            'status'  => true,
            'message' => 'Pesanan berhasil dicatat',
            'data'    => $pesanan->load(['pelanggan', 'menu']),
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $pesanan = Pesanan::with(['pelanggan', 'menu'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $pesanan,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:diproses,selesai,dibatalkan',
        ]);

        DB::transaction(function () use ($pesanan, $validated) {
            // Kembalikan stok otomatis jika pesanan baru saja dibatalkan
            $baruDibatalkan = $pesanan->status !== 'dibatalkan'
                && $validated['status'] === 'dibatalkan';

            $pesanan->update($validated);

            if ($baruDibatalkan) {
                $pesanan->menu()->increment('stok', $pesanan->jumlah);
            }
        });

        return response()->json([
            'status'  => true,
            'message' => 'Data pesanan berhasil diperbarui',
            'data'    => $pesanan->load(['pelanggan', 'menu']),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $pesanan = Pesanan::findOrFail($id);

        DB::transaction(function () use ($pesanan) {
            // Jika pesanan belum dibatalkan, kembalikan stoknya
            if ($pesanan->status !== 'dibatalkan') {
                $pesanan->menu()->increment('stok', $pesanan->jumlah);
            }

            $pesanan->delete();
        });

        return response()->json([
            'status'  => true,
            'message' => 'Data pesanan berhasil dihapus',
        ]);
    }
}