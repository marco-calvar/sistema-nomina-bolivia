<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Empleado;

class EsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\ResponseFactory)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\ResponseFactory
     */
    public function handle(Request $request, Closure $next)
    {
        // Si el usuario es empleado, denegar acceso
        $empleado = Empleado::where('user_id', auth()->id())->first();
        
        if ($empleado) {
            abort(403, 'No tienes permiso para acceder a esta sección');
        }
        
        return $next($request);
    }
}
