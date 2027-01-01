<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaginationResource;
use App\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected $roleService;

    public function __construct()
    {
        $this->roleService = new RoleService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $roles = $this->roleService->get($request->query());

            return response()->json(
                new PaginationResource($roles),
                200
            );
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get roles data',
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
                'name' => 'required|string|max:255|unique:roles,name',
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|distinct',
            ]);

            $data = $this->roleService->store($validated);

            return response()->json([
                'message' => 'successfully created data',
                'data' => $data,
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to create role data',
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
            $data = $this->roleService->show($id);

            if (!$data) {
                return response()->json([
                    'message' => 'Role not found',
                ], 404);
            }

            return response()->json([
                'message' => 'successfully retrieved data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to get role data',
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
                'name' => 'sometimes|string|max:255|unique:roles,name,' . $id,
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|distinct',
            ]);

            $data = $this->roleService->update($validated, $id);

            return response()->json([
                'message' => 'successfully updated data',
                'data' => $data,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to update role data',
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
            $this->roleService->delete($id);

            return response()->json([
                'message' => 'successfully deleted data',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed to delete role data',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
