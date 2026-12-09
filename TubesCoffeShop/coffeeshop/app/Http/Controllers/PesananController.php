<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function __construct(
        private readonly PesananService $pesananService,
    ) {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data'   => $this->pesananService->semua(),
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

        $pesanan = $this->pesananService->buatPesanan(
            (int) $validated['id_pelanggan'],
            (int) $validated['id_menu'],
            (int) $validated['jumlah'],
            $validated['tanggal_pesan'],
        );

        return response()->json([
            'status'  => true,
            'message' => 'Pesanan berhasil dicatat',
            'data'    => $pesanan,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(StatusPesanan::class)],
        ]);

        $pesanan = $this->pesananService->ubahStatus(
            (int) $id,
            StatusPesanan::from($validated['status']),
        );

        return response()->json([
            'status'  => true,
            'message' => 'Data pesanan berhasil diperbarui',
            'data'    => $pesanan,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $this->pesananService->hapus((int) $id);

        return response()->json([
            'status'  => true,
            'message' => 'Data pesanan berhasil dihapus',
        ]);
    }
}