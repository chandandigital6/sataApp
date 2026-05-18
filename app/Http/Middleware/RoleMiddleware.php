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
    public function handle(Request $request, Closure $next, string $role)
    {
        if (auth()->guest()) return redirect()->route('index');

        if ($role === 'SuperAdmin' && auth()->user()->role === 'SuperAdmin'){
            return $next($request);
        }

        if ($role === 'Admin' && in_array(auth()->user()->role, ['Admin', 'SuperAdmin'])){
            return $next($request);
        }

        return redirect()->route('admin.dashboard');
    }
}
