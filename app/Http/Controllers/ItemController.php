<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Menampilkan daftar semua item beserta kategorinya.
     */
    public function index()
    {
        // Menggunakan with('category') untuk menghindari masalah N+1 query
        return response()->json(Item::with('category')->get());
    }

    /**
     * Menyimpan item baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi wajib dilakukan agar tidak ada data kosong atau tipe data salah
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id', // Pastikan kategori ada di tabel categories
        ]);

        $item = Item::create($validated);

        // Mengembalikan item baru beserta data kategorinya
        return response()->json($item->load('category'), 201);
    }

    /**
     * Menampilkan detail satu item tertentu.
     */
    public function show(Item $item)
    {
        // Menggunakan Route Model Binding, $item otomatis dicari berdasarkan ID di URL
        return response()->json($item->load('category'));
    }

    /**
     * Memperbarui data item.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'quantity'    => 'sometimes|integer|min:0',
            'price'       => 'sometimes|numeric|min:0',
            'category_id' => 'sometimes|exists:categories,id',
        ]);

        $item->update($validated);

        return response()->json($item->load('category'));
    }

    /**
     * Menghapus item dari database.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return response()->json(null, 204);
    }
}