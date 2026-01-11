<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan semua produk (untuk daftar barang di Kasir)
    public function index()
    {
        $products = Product::with('category')->get();
        return response()->json([
            'success' => true,
            'data'    => $products
        ]);
    }

    // Menambah produk baru (untuk menu Admin)
    public function store(Request $request)
    {
        $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'barcode'         => 'nullable|string|unique:products,barcode',
            'stock'           => 'required|integer|min:0',
            'price_retail'    => 'required|numeric|min:0',
            'price_wholesale' => 'required|numeric|min:0',
        ]);

        $product = Product::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data'    => $product
        ], 201);
    }
    public function show($id)
    {
        $product = \App\Models\Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }
    public function update(Request $request, $id)
    {
        // 1. Cari produk berdasarkan ID (UUID)
        $product = \App\Models\Product::find($id);

        // 2. Jika produk tidak ditemukan, kirim pesan error
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        // 3. Validasi data yang dikirim dari Postman
        $validatedData = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'barcode'         => 'required|string|unique:products,barcode,' . $id, // Abaikan barcode milik produk ini sendiri
            'stock'           => 'required|integer|min:0',
            'price_retail'    => 'required|numeric|min:0',
            'price_wholesale' => 'required|numeric|min:0',
        ]);

        // 4. Update data produk
        $product->update($validatedData);

        // 5. Kirim respon sukses
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data'    => $product
        ]);
    }
    public function destroy($id)
    {
        // 1. Cari produk berdasarkan ID (UUID)
        $product = \App\Models\Product::find($id);

        // 2. Jika produk tidak ditemukan
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }

        // 3. Hapus produk dari database
        $product->delete();

        // 4. Kirim respon sukses
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
