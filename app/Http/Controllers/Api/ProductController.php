<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreProductRequest;
use App\Http\Requests\Api\UpdateProductRequest;
use App\Services\ProductService;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProductController extends Controller
{
    use AuthorizesRequests;

    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Menampilkan semua produk.
     * Semua user (Admin & Kasir) biasanya boleh melihat stok.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        return response()->json([
            'success' => true,
            'data' => $this->productService->getAllProducts()
        ]);
    }

    /**
     * Menambahkan produk baru.
     * Hanya Admin yang boleh (diatur di ProductPolicy).
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $this->authorize('create', Product::class);

        $product = $this->productService->createProduct($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    /**
     * Menampilkan detail produk.
     */
    public function show($id): JsonResponse
    {
        $product = $this->productService->getProductById($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Memperbarui data produk.
     * Hanya Admin yang boleh.
     */
    public function update(UpdateProductRequest $request, $id): JsonResponse
    {
        // Ambil data produk dulu untuk dicek oleh Policy
        $product = Product::findOrFail($id);

        // Cek apakah user boleh update produk ini
        $this->authorize('update', $product);

        $updatedProduct = $this->productService->updateProduct($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui',
            'data' => $updatedProduct
        ]);
    }

    /**
     * Menghapus produk.
     * Hanya Admin yang boleh.
     */
    public function destroy($id): JsonResponse
    {
        // Ambil data produk dulu untuk dicek oleh Policy
        $product = Product::findOrFail($id);

        // Cek apakah user boleh delete produk ini
        $this->authorize('delete', $product);

        $this->productService->deleteProduct($id);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
