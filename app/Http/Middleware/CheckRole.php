<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $userRole = $user->role;

        // Convert comma or pipe-separated roles to array
        if (is_string($roles)) {
            $allowedRoles = array_map('trim', explode(',', $roles));
        } else {
            $allowedRoles = is_array($roles) ? $roles : [$roles];
        }
        
        // Debug logging
        \Log::info('CheckRole Debug', [
            'user_role' => $userRole,
            'allowed_roles' => $allowedRoles,
            'roles_param' => $roles,
            'request_url' => $request->url(),
            'explode_result' => explode(',', $roles)
        ]);
        
        // Check if user role matches any of the allowed roles
        if (!in_array($userRole, $allowedRoles)) {
            abort(403, "Unauthorized access. User role: {$userRole}, Allowed: " . implode(',', $allowedRoles));
        }

        return $next($request);
    }
}