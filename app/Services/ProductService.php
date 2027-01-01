<?php

namespace App\Services;

use App\Models\product;
use Exception;

class ProductService
{
    public function get(array $params = [])
    {
        try {
            $search = $params['search'] ?? null;
            $query = product::query();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('name', '%' . $search . '%')
                        ->orWhereLike('description', '%' . $search . '%');
                });
            }

            return $query->paginate(10)->appends(request()->query());
        } catch (Exception $th) {
            throw new Exception('Failed to load data: ' . $th->getMessage());
        }
    }

    public function store(array $data)
    {
        try {
            return product::create($data);
        } catch (Exception $th) {
            throw new Exception('Failed to create data: ' . $th->getMessage());
        }
    }

    public function show(int $id)
    {
        try {
            $products = Product::findOrFail($id);

            return $products;
        } catch (Exception $th) {
            throw new Exception('Failed to load data: ' . $th->getMessage());
        }
    }

    public function update(array $data, int $id)
    {
        try {
            $item = product::findOrFail($id);

            $item->update([
                'name' => $data['name'] ?? $item->name,
                'description' => $data['description'] ?? $item->description,
                'price' => $data['price'] ?? $item->price,
                'stock' => $data['stock'] ?? $item->stock,
            ]);

            return $item;
        } catch (Exception $th) {
            throw new Exception('Failed to update data: ' . $th->getMessage());
        }
    }

    public function delete(int $id)
    {
        try {
            $item = product::findOrFail($id);

            if ($item->orderItems()->exists()) {
                throw new Exception('Product cannot be deleted because it is already used in an order.');
            }

            $item->delete();

            return true;
        } catch (Exception $th) {
            throw new Exception('Failed to delete data: ' . $th->getMessage());
        }
    }
}
