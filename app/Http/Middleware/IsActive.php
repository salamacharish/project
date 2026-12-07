<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check kung naka-login at kung active ang account (is_active == 1)
        if (Auth::check() && Auth::user()->is_active == 1) {
            return $next($request);
        }

        // Kung inactive, i-logout at ibalik sa login page
        if (Auth::check()) {
            Auth::logout();
            return redirect()->route('login')->with('danger', 'Your account is inactive. Please contact the administrator.');
        }

        return redirect()->route('login');
    }
}