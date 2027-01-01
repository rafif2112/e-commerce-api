<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaginationResource;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService;
    }

    public function index(Request $request)
    {
        try {
            $user = $request->user();

            $data = $this->orderService->get($user, $request->query());

            return response()->json(
                new PaginationResource($data)
            , 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get order data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.productId' => 'required|integer|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
            ]);

            $user = $request->user();

            $data = $this->orderService->store($user, $validated['items']);

            return response()->json([
                'message' => 'successfully created data',
                'data' => $data,
            ], 201);
        } catch (BadRequestHttpException $e) {
            return response()->json([
                'message' => 'failed to create order',
                'error' => $e->getMessage(),
            ], 400);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to create order data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function show(Request $request, string $id)
    {
        try {
            $user = $request->user();

            $data = $this->orderService->show($id, $user);

            if (!$data) {
                return response()->json([
                    'message' => 'Order not found',
                ], 404);
            }

            return response()->json([
                'message' => 'successfully retrieved data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get order data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|string|in:pending,paid,shipped,completed,cancelled',
            ]);

            $data = $this->orderService->update($validated, $id);

            return response()->json([
                'message' => 'successfully updated data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to update order data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, string $id)
    {
        try {
            $user = $request->user();

            $this->orderService->delete($id, $user);

            return response()->json([
                'message' => 'successfully deleted data',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to delete order data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
