<?php

namespace App\Services;

use App\Models\order;
use App\Models\product;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class OrderService
{
    public function get(User $user, array $params = [])
    {
        try {
            $query = order::with(['items.product', 'user:id,name,email']);

            if (!$user->hasPermission('order.viewAll')) {
                $query->where('user_id', $user->id);
            }

            if (!empty($params['status'])) {
                $query->where('status', $params['status']);
            }

            return $query->latest()->paginate(10)->appends(request()->query());
        } catch (Exception $th) {
            throw new Exception('Failed to load data: ' . $th->getMessage());
        }
    }

    public function show(int $id, User $user)
    {
        try {
            $query = order::with(['items.product', 'user:id,name,email']);

            if (!$user->hasPermission('order.viewAll')) {
                $query->where('user_id', $user->id);
            }

            return $query->find($id);
        } catch (Exception $th) {
            throw new Exception('Failed to load data: ' . $th->getMessage());
        }
    }

    public function store(User $user, array $items)
    {
        return DB::transaction(function () use ($user, $items) {
            $totalPrice = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $productId = $item['productId'];
                $quantity = (int) $item['quantity'];

                $product = product::where('id', $productId)->lockForUpdate()->first();

                if (!$product) {
                    throw new BadRequestHttpException("Produk dengan ID {$productId} tidak ditemukan.");
                }

                if ($product->stock < $quantity) {
                    throw new BadRequestHttpException(
                        "Stok produk '{$product->name}' tidak mencukupi. Tersisa: {$product->stock}, permintaan: {$quantity}."
                    );
                }

                $subtotal = $product->price * $quantity;
                $totalPrice += $subtotal;

                $product->decrement('stock', $quantity);

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $newOrder = order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            $newOrder->items()->createMany($orderItemsData);

            return $newOrder->load(['items.product', 'user:id,name,email']);
        });
    }

    public function update(array $data, int $id)
    {
        try {
            $item = order::findOrFail($id);

            $item->update([
                'status' => $data['status'] ?? $item->status,
            ]);

            $item->load(['items.product', 'user:id,name,email']);

            return $item;
        } catch (Exception $th) {
            throw new Exception('Failed to update data: ' . $th->getMessage());
        }
    }

    public function delete(int $id, User $user)
    {
        return DB::transaction(function () use ($id, $user) {
            $query = order::with('items');

            if (!$user->hasPermission('order.viewAll')) {
                $query->where('user_id', $user->id);
            }

            $item = $query->findOrFail($id);

            foreach ($item->items as $orderItem) {
                $product = product::find($orderItem->product_id);
                if ($product) {
                    $product->increment('stock', $orderItem->quantity);
                }
            }

            $item->delete();

            return true;
        });
    }
}
