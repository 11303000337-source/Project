<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleGateMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $request->session()->get('auth_role');
        $authId = $request->session()->get('auth_id');

        if (!$role || !$authId) {
            return redirect()->route('auth.login')->with('error', 'Please login first.');
        }

        if (!empty($roles) && !in_array($role, $roles, true)) {
            return redirect()->route('home')->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}
