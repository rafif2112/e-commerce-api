<?php

namespace App\Services;

use App\Models\role;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function register($param)
    {
        try {
            $password = bcrypt($param['password']);

            $roleId = role::where('name', 'customer')->value('id');

            $user = User::create([
                'name' => $param['name'],
                'role_id' => $roleId,
                'email' => $param['email'],
                'password' => $password
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'data' => $user,
                'token' => $token
            ];
        } catch (Exception $th) {
            throw new Exception('Failed to create data: ' . $th->getMessage());
        }
    }
}