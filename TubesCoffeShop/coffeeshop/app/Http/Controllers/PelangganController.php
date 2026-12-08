<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(): JsonResponse
    {
        $pelanggan = Pelanggan::latest()->get();

        return response()->json([
            'status' => true,
            'data'   => $pelanggan,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_pelanggan' => 'required|string|max:20|unique:pelanggan,kode_pelanggan',
            'nama_pelanggan' => 'required|string|max:255',
        ]);

        $pelanggan = Pelanggan::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Pelanggan berhasil ditambahkan',
            'data'    => $pelanggan,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $pelanggan,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $pelanggan = Pelanggan::findOrFail($id);

       $validated = $request->validate([
            'kode_pelanggan' => 'sometimes|required|string|max:20|unique:pelanggan,kode_pelanggan,' . $pelanggan->id,
            'nama_pelanggan' => 'sometimes|required|string|max:255',
        ]);

        $pelanggan->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data pelanggan berhasil diperbarui',
            'data'    => $pelanggan,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Pelanggan berhasil dihapus',
        ]);
    }
}