<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Product;

class ProductController extends Controller
{
    // MENAMPILKAN SEMUA PRODUK (GET)
    public function index()
    {
        try {
            Log::info('Menampilkan semua produk');

            $products = Product::all();

            return response()->json([
                'success' => true,
                'message' => 'List of products',
                'data' => $products
            ], 200);

        } catch (\Exception $e) {

            Log::error('Gagal menampilkan produk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve products',
                'data' => null
            ], 500);
        }
    }

    // MENAMBAHKAN PRODUK (POST)
    public function store(Request $request)
    {
        try {
            Log::info('Proses menambahkan produk dimulai');

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
            ]);

            $product = Product::create($validated);

            Log::info('Produk berhasil ditambahkan', [
                'product_id' => $product->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $product
            ], 201);

        } catch (\Exception $e) {

            Log::error('Gagal menambahkan produk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create product',
                'data' => null
            ], 500);
        }
    }

    // MENAMPILKAN DETAIL PRODUK (GET)
    public function show(string $id)
    {
        try {
            Log::info('Mencari produk dengan ID: ' . $id);

            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                    'data' => null
                ], 404);
            }
            return response()->json([
                'success' => true,
                'message' => 'Product details',
                'data' => $product
            ], 200);

        } catch (\Exception $e) {

            Log::error('Gagal mencari produk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve product',
                'data' => null
            ], 500);
        }
    }

    // MENGUBAH PRODUK (PUT)
    public function update(Request $request, string $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                    'data' => null
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|nullable|string',
                'price' => 'sometimes|required|numeric|min:0',
                'stock' => 'sometimes|required|integer|min:0',
            ]);

            $product->update($validated);

            Log::info('Produk berhasil diperbarui', [
                'product_id' => $product->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $product
            ], 200);

        } catch (\Exception $e) {

            Log::error('Gagal memperbarui produk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update product',
                'data' => null
            ], 500);
        }
    }

    // MENGHAPUS PRODUK (DELETE)
    public function destroy(string $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                    'data' => null
                ], 404);
            }

            $product->delete();

            Log::info('Produk berhasil dihapus', [
                'product_id' => $id
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
                'data' => null
            ], 200);

        } catch (\Exception $e) {

            Log::error('Gagal menghapus produk: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product',
                'data' => null
            ], 500);
        }
    }
}
