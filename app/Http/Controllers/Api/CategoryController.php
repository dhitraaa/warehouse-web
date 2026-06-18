<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // GET semua kategori
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return response()->json([
            'data' => $categories
        ]);
    }

    // POST buat kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            'name'        => $request->name,
            'description' => $request->description,
            'is_active'   => true,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil dibuat.',
            'data'    => $category
        ], 201);
    }

    // GET detail kategori
    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $category]);
    }

    // PUT update kategori
    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        $request->validate([
            'name'        => 'sometimes|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
        ]);

        $category->update($request->only(['name', 'description', 'is_active']));

        return response()->json([
            'message' => 'Kategori berhasil diupdate.',
            'data'    => $category
        ]);
    }

    // DELETE nonaktifkan kategori (soft disable, bukan hapus)
    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        $category->update(['is_active' => false]);

        return response()->json([
            'message' => 'Kategori berhasil dinonaktifkan.'
        ]);
    }
}