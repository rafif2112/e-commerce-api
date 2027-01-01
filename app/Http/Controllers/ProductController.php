<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaginationResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct()
    {
        $this->productService = new ProductService;
    }

    public function index(Request $request)
    {
        try {
            $data = $this->productService->get($request->query());

            return response()->json(
                new PaginationResource($data),
                200
            );
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get product data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
            ]);

            $data = $this->productService->store($validated);

            return response()->json([
                'message' => 'successfully created data',
                'data' => $data,
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to create product data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $data = $this->productService->show($id);

            if (!$data) {
                return response()->json([
                    'message' => 'Product not found',
                ], 404);
            }

            return response()->json([
                'message' => 'successfully retrieved data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get product data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'price' => 'sometimes|numeric|min:0',
                'stock' => 'sometimes|integer|min:0',
            ]);

            $data = $this->productService->update($validated, $id);

            return response()->json([
                'message' => 'successfully updated data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to update product data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $this->productService->delete($id);

            return response()->json([
                'message' => 'successfully deleted data',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to delete product data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
