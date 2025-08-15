<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // GET /api/products?search=keyword
    public function index(Request $request): JsonResponse
    {
        try {
            $q = $request->query('search');

            $products = Product::query()
                ->when(
                    $q,
                    fn($query) =>
                    $query->where('NamaProduk', 'like', "%{$q}%")
                )
                ->orderBy('ID', 'desc')
                ->paginate(10);

            return response()->json([
                'status' => 'success',
                'message' => 'Products retrieved successfully',
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem(),
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve products',
                'products' => null,
            ], 500);
        }
    }

    // GET /api/products/{id}
    public function show($id): JsonResponse
    {
        try {
            $product = Product::find($id);

            if ($product) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Product retrieved successfully',
                    'product' => $product
                ], 200);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Product not found',
                    'product' => null
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve product',
            'product' => null,
        ], 500);
        } 
    }
}
