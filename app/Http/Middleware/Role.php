<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $module, ?string $action = null): Response
    {
        $user = $request->user();

        if (!$user || !$user->roles) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        $action = $action ?? $request->route()->getActionMethod();
        $permission = "{$module}.{$action}";

        $permissions = $user->roles->permissions ?? [];

        if (!in_array($permission, $permissions)) {
            return response()->json([
                'message' => 'You dont have permission to access this resource'
            ], 403);
        }

        return $next($request);
    }
}
