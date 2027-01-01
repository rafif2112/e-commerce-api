<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login(Request $request) 
    {
        $user = User::with('roles')
            ->where('email', $request->email)
            ->first();

        if (!$user){
            return response()->json([
                'message' => 'Email atau password salah'
            ], 400);
        }

        if (Hash::check($request->password, $user->password) === false) {
            return response()->json([
                'message' => 'Username atau password salah'
            ], 400);
        }

        $token_name = 'auth_token';

        $token = $user->createToken($token_name)->plainTextToken;

        return response()->json([
            'message' => 'Successfully loged in',
            'data' => $user,
            'token' => $token,
        ], 200);
    }

    public function logout(Request $request) 
    {
        try {
            $token = $request->user()->currentAccessToken();

            if ($token && method_exists($token, 'delete')) {
                $token->delete();
            } 

            return response()->json([
                'message' => 'Successfully logged out'
            ],200);
        } catch (\Throwable $error) {
            return response()->json([
                'message' => 'logout failed: ' . $error->getMessage(),
            ], 400);

        }
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8'
        ]);

        $return = $this->authService->register($validated);

        return response()->json([
            'message' => 'Successfully registered',
            ...$return
        ], 201);
    }
}