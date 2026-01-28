<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckActiveUser{
    public function handle(Request $request, Closure $next){
        $isChecked = Auth::check();
        if ($isChecked) {
            $currentUser = Auth::user();
            $user = $currentUser;
            /** @var \App\Models\User $user */

            if (!$user->is_active) {
                $user->tokens()->delete();
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda belum diaktivasi. Silakan hubungi administrator.'
                ], 403);
            }
        }
        return $next($request);
    }
}
