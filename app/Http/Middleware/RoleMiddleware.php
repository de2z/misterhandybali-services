<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if( in_array($role , ['admin' , 'vendor' , 'customer']) && $role === $request->user()->role ) return $next($request);

        return response()->json('unauthorized' , 401);
    }
}
