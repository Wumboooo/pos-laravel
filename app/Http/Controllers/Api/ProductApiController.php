<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // Mengambil semua data produk
    public function index() {
        $products = Product::with('category')->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Produk',
            'data'    => $products
        ], 200);
    }

    // Update stok via API
    public function updateStock(Request $request, $id) {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $product->update(['stock' => $request->stock]);

        return response()->json([
            'success' => true,
            'message' => 'Stok berhasil diperbarui',
            'data'    => $product
        ], 200);
    }
}