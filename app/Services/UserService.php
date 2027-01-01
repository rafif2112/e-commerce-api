<?php

namespace App\Services;

use App\Models\User;
use Exception;

class UserService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function get(array $params = [])
    {
        try {
            $search = $params['search'] ?? [];
            $query = User::with('roles');

            if ($search) {
                $query->where(function ($qry) use ($search) {
                    $qry->whereLike('name', '%' . $search . '%')
                        ->orWhereLike('email', '%' . $search . '%');
                });
            }

            $return = $query->paginate(10)->appends(request()->query());

            return $return;
        } catch (Exception $th) {
            throw new Exception('Error retreiving data: ' . $th->getMessage());
        }
    }

    public function store(array $userData)
    {
        try {
            $userData['password'] = bcrypt($userData['password']);

            $user = User::create($userData);

            $user->load('roles');

            return $user;
        } catch (Exception $th) {
            throw new Exception('Failed to create data: ' . $th->getMessage());
        }
    }

    public function show(int $id)
    {
        try {
            $user = User::with('roles')
                ->where('id', $id)
                ->first();
            
            return $user;    
        } catch (Exception $th) {
            throw new Exception('Error retreiving data: ' . $th->getMessage());
        }
    }

    public function update(array $userData, int $id)
    {
        try {
            $user = User::findOrFail($id);

            if (!empty($userData['password'])) {
                $userData['password'] = bcrypt($userData['password']);
            } else {
                unset($userData['password']);
            }

            $user->update([
                'role_id' => $userData['role_id'] ?? $user->role_id,
                'name' => $userData['name'] ?? $user->name,
                'email' => $userData['email'] ?? $user->email,
                'password' => $userData['password'] ?? $user->password,
            ]);

            $user->load('role');

            return $user;
        } catch (Exception $th) {
            throw new Exception('Failed to update data: ' . $th->getMessage());
        }
    }

    public function delete(int $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return true;
        } catch (Exception $th) {
            throw new Exception('Failed to delete data: ' . $th->getMessage());
        }
    }
}
