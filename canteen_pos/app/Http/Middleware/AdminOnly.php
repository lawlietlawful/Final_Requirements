<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Handle an incoming request.
     * Enforce strict role-based access control for administrative areas.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = strtolower(Auth::user()->role ?? '');
        $isAdmin = str_contains($role, 'admin') || str_contains($role, 'manager');

        if (!$isAdmin) {
            return redirect()->route('pos')->with('error', 'Administrator privileges are required to access this area.');
        }

        return $next($request);
    }
}
