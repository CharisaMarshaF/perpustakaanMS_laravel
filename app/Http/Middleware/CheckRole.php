<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::guard('staff')->user(); // karena auth:staff

        if (!$user || !in_array($user->role, $roles)) {
            abort(403, 'Unauthorized'); // bisa redirect ke dashboard jika mau
        }

        return $next($request);
    }
}
