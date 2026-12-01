<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    // role pengambilan dengan route seperti admin
    public function handle(Request $request, Closure $next, $role)
    {
        // kalau role user tidak sama, tolak
        if (auth()->user()->role != $role) {
            abort(403, 'Kamu tidak punya akses ke halaman ini');
        }

        return $next($request);
    }
}
