<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IpRestriction
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowed = array_filter(array_map('trim', explode(',', (string) env('ALLOWED_IPS', ''))));
        if (empty($allowed)) {
            return $next($request);
        }

        $ip = $request->ip();
        if (!in_array($ip, $allowed, true)) {
            abort(403, 'IP tidak diizinkan');
        }

        return $next($request);
    }
}
