<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || (!auth()->user()->is_admin && auth()->user()->role !== 'admin')) {
            abort(403, 'No tienes acceso a esta sección.');
        }
        return $next($request);
    }
}