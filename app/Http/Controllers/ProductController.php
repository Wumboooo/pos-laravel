<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'description' => 'nullable|string',
        ]);

        // Upload gambar
        if ($request->hasFile('image')) {
        $filename = time() . '.' . $request->image->extension();

        $request->image->storeAs(
            'product_images',
            $filename,
            'public'
        );

        $data['image'] = $filename; // SIMPAN NAMA FILE SAJA
    }


        Product::create($data);

        return back()->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {

        if ($product->image) {
            Storage::disk('public')
                ->delete('product_images/' . $product->image);
        }

        $filename = time() . '.' . $request->image->extension();

        $request->image->storeAs(
            'product_images',
            $filename,
            'public'
        );

        $data['image'] = $filename;
    }


        $product->update($data);

        return back()->with('success', 'Produk diperbarui');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        $product->update([
            'stock' => $request->stock
        ]);

        return back()->with('success', 'Stok berhasil diperbarui');
    }

}
