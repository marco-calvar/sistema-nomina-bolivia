<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermiso
{
    public function handle(Request $request, Closure $next, $permiso)
    {
        if (!auth()->check()) {
            abort(401, 'No autenticado');
        }

        if (!auth()->user()->tienePermiso($permiso)) {
            abort(403, "No tienes permiso para: $permiso");
        }

        return $next($request);
    }
}
