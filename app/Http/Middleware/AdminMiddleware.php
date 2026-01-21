<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Equivalent to App_Controller authentication check
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user is admin (role_id = 1 or admin role)
        $user = Auth::user();
        if (!isset($user->role_id) || $user->role_id != 1) {
            // You can customize this based on your role system
            return redirect()->route('login')->with('error', 'Access denied. Admin access required.');
        }

        return $next($request);
    }
}
