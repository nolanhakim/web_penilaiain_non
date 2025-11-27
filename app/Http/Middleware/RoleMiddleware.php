<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        // cek role user
        if (strtolower(Auth::user()->role) !== strtolower($role)) {
            abort(403, 'Akses dilarang.');
        }

        return $next($request);
    }
}
