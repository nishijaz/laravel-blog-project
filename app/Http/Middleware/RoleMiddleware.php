<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    
    public function handle(Request $request, Closure $next, $roleId)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    if ((int)Auth::user()->role !== (int)$roleId) {
        abort(403, 'Unauthorized');
    }

    return $next($request);
}
}