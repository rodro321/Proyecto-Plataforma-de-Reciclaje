<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next) {
    /** @var \Illuminate\Contracts\Auth\Guard $auth */
    $auth = auth();
    
    if ($auth->check() && $auth->user()->hasRole('administrador')) {
        return $next($request);
    }
    return redirect('/home')->with('error', 'Acceso denegado');
}
}
