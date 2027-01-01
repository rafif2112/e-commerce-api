<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaginationResource;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct()
    {
        $this->userService = new UserService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $data = $this->userService->get($request->query());

            return response()->json(
                new PaginationResource($data)
            , 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get user data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'role_id' => 'required|integer|exists:roles,id',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8',
            ]);

            $data = $this->userService->store($validated);

            return response()->json([
                'message' => 'successfully created data',
                'data' => $data,
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to create user data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $data = $this->userService->show($id);

            if (!$data) {
                return response()->json([
                    'message' => 'User not found',
                ], 404);
            }

            return response()->json([
                'message' => 'successfully retrieved data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get user data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'nullable|string|max:255',
                'role_id' => 'nullable|integer|exists:roles,id',
                'email' => 'nullable|email|unique:users,email,' . $id,
                'password' => 'nullable|string|min:8',
            ]);

            $data = $this->userService->update($validated, $id);

            return response()->json([
                'message' => 'successfully updated data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to update user data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->userService->delete($id);

            return response()->json([
                'message' => 'successfully deleted data',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to delete user data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
