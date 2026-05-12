<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle($request, Closure $next, ...$roles)
{
    $user = $request->user(); // Usuario autenticado

    if ($user && in_array($user->role, $roles)) {
        return $next($request);
    }

    return redirect('dashboard')->with('error', 'No tienes permiso para acceder a esta sección.');
}
}  //mi name is sharly andres mosquera , how are you? please write me a code for
