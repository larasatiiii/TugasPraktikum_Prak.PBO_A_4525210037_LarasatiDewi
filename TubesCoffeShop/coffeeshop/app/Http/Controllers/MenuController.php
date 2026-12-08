<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(): JsonResponse
    {
        $menu = Menu::latest()->get();

        return response()->json([
            'status' => true,
            'data'   => $menu,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode_menu' => 'required|string|max:20|unique:menu,kode_menu',
            'nama_menu' => 'required|string|max:255',
            'kategori'  => 'required|in:kopi,non-kopi,makanan',
            'harga'     => 'required|integer|min:0',
            'stok'      => 'required|integer|min:0',
        ]);

        $menu = Menu::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Menu berhasil ditambahkan',
            'data'    => $menu,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $menu = Menu::findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $menu,
        ]);
    }

   public function update(Request $request, string $id): JsonResponse
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'kode_menu' => 'sometimes|required|string|max:20|unique:menu,kode_menu,' . $menu->id,
            'nama_menu' => 'sometimes|required|string|max:255',
            'kategori'  => 'sometimes|required|in:kopi,non-kopi,makanan',
            'harga'     => 'sometimes|required|integer|min:0',
            'stok'      => 'sometimes|required|integer|min:0',
        ]);

        $menu->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Data menu berhasil diperbarui',
            'data'    => $menu,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Menu berhasil dihapus',
        ]);
    }
}