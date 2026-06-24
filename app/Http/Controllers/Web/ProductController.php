<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.index', compact('categories'));
    }

    public function data(Request $request)
    {
        $products = Product::with('category')
            ->when($request->get('search'), function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $products]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|string|unique:products,barcode',
            'stock' => 'required|integer|min:0',
            'price_retail' => 'required|numeric|min:0',
        ]);

        if (empty($validated['barcode'])) {
            $validated['barcode'] = Product::generateBarcode();
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product->load('category'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|string|unique:products,barcode,' . $id,
            'stock' => 'required|integer|min:0',
            'price_retail' => 'required|numeric|min:0',
        ]);

        if (empty($validated['barcode'])) {
            $validated['barcode'] = Product::generateBarcode();
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data' => $product->fresh()->load('category'),
        ]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus',
        ]);
    }

    public function generateBarcodeAjax()
    {
        return response()->json([
            'success' => true,
            'data' => Product::generateBarcode(),
        ]);
    }

    public function printBarcode($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.barcode', compact('product'));
    }
}
