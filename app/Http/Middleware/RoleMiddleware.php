<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    // Usage: ->middleware('role:developer') or 'role:recruiter'
    public function handle(Request $request, Closure $next, string $role)
    {
        if ($request->user()->role !== $role) {
            abort(403, 'You are not allowed to open this page.');
        }

        return $next($request);
    }
}
