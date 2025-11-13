<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $userRole = $user->role;

        \Log::info('TestRole Debug', [
            'user_role' => $userRole,
            'allowed_roles' => $roles,
            'request_url' => $request->url()
        ]);

        if (!in_array($userRole, $roles)) {
            abort(403, "Test - User role: {$userRole}, Allowed: " . implode(',', $roles));
        }

        return $next($request);
    }
}