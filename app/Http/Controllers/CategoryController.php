<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Menampilkan semua kategori.
     */
    public function index()
    {
        return response()->json(Category::all());
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        // Validasi data adalah praktik terbaik agar tidak ada data kosong
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create($validated);
        return response()->json($category, 201);
    }

    /**
     * Menampilkan satu kategori spesifik.
     */
    public function show(Category $category)
    {
        // Karena Route Model Binding, $category sudah berisi data, tidak perlu findOrFail($id)
        return response()->json($category);
    }

    /**
     * Memperbarui kategori.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(null, 204);
    }
}