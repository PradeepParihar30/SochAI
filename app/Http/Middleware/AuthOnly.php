<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthOnly
{
    public function handle(Request $request, Closure $next)
    {
        // Allow logged-in users
        if (session('user_id')) {
            return $next($request);
        }

        // Allow guest sessions
        if (session('is_guest')) {
            return $next($request);
        }

        // No session at all → send to login
        return redirect('/login');
    }
}