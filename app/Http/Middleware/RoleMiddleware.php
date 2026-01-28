<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware{
    public function handle(Request $request, Closure $next, ...$roles){
        $isChecked = Auth::check();
        if (!$isChecked) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $currentUser = Auth::user();
        $user = $currentUser;
        /** @var \App\Models\User $user */
        $userRole = $user->role->name;

        if (!in_array($userRole, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Role Anda tidak memiliki izin untuk mengakses resource ini.'
            ], 403);
        }
        return $next($request);
    }
}
