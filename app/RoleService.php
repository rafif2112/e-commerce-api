<?php

namespace App;

use App\Models\role;
use Exception;

class RoleService
{
    public function get(array $params = [])
    {
        try {
            $search = $params['search'] ?? null;
            $query = role::query();

            if ($search) {
                $query->whereLike('name', '%' . $search . '%');
            }

            return $query->paginate(10)->appends(request()->query());
        } catch (Exception $th) {
            throw new Exception('Failed to load data: ' . $th->getMessage());
        }
    }

    public function store(array $data)
    {
        try {
            return role::create($data);
        } catch (Exception $th) {
            throw new Exception('Failed to create data: ' . $th->getMessage());
        }
    }

    public function show(int $id)
    {
        try {
            return role::findOrFail($id);
        } catch (Exception $th) {
            throw new Exception('Failed to load data: ' . $th->getMessage());
        }
    }

    public function update(array $data, int $id)
    {
        try {
            $role = role::findOrFail($id);

            $role->update([
                'name' => $data['name'] ?? $role->name,
                'permissions' => array_key_exists('permissions', $data) ? $data['permissions'] : $role->permissions,
            ]);

            return $role->fresh();
        } catch (Exception $th) {
            throw new Exception('Failed to update data: ' . $th->getMessage());
        }
    }

    public function delete(int $id)
    {
        try {
            $role = role::findOrFail($id);
            $role->delete();

            return true;
        } catch (Exception $th) {
            throw new Exception('Failed to delete data: ' . $th->getMessage());
        }
    }
}
