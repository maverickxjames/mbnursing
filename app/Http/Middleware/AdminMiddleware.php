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
     */
    public function handle(Request $request, Closure $next, string $role = 'staff'): Response
    {
        // 1. Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('admin.login')->withErrors(['email' => 'Please login to access the dashboard.']);
        }

        $user = Auth::user();

        // 2. Validate role requirements
        if ($role === 'superadmin' && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized. Superadmin role required.');
        }

        if ($role === 'admin' && !$user->isAdmin()) {
            abort(403, 'Unauthorized. Administrative permissions required.');
        }

        if ($role === 'staff' && !$user->isStaff()) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
