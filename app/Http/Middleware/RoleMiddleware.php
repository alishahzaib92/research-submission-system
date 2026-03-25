<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    // Handle user role authorization
    public function handle($request, Closure $next, $role)
    {
        // Check if user is authenticated and has required role
        if (Auth::check() && Auth::user()->role === $role) {
            return $next($request);
        }

        // Deny access if role does not match
        abort(403, 'Unauthorized action.');
    }
}
