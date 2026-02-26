<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        // Ambil semua kategori
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi nama kategori
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name'
        ]);

        Category::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, Category $category)
    {
        // Validasi update (ignore id saat unique)

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->ignore($category->id)
            ]
        ]);


        $category->update($data);

        return back()->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Category $category)
    {
        // Cegah hapus kategori jika masih punya produk
        if ($category->products()->exists()) {
            return back()->withErrors('Kategori masih digunakan produk');
        }

        $category->delete();
        return back()->with('success', 'Kategori dihapus');
    }
}
