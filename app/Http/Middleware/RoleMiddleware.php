<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request and verify user role.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return match ($role) {
                'admin' => redirect()->route('admin.login')->with('error', 'Please log in as an administrator.'),
                'station' => redirect()->route('station.login')->with('error', 'Please log in to your water station account.'),
                default => redirect()->route('customer.login')->with('error', 'Please log in to continue.'),
            };
        }

        $user = Auth::user();

        if ($user->status === 'Suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('intro')->with('error', 'Your account has been suspended.');
        }

        if ($user->role !== $role) {
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'station' => redirect()->route('station.dashboard'),
                default => redirect()->route('customer.discover'),
            };
        }

        return $next($request);
    }
}
