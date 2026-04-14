<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Redirect to role-specific dashboard if accessing generic dashboard
            if ($request->routeIs('dashboard')) {
                if ($user->hasRole('admin')) {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->hasRole('school-admin')) {
                    return redirect()->route('school.dashboard');
                } elseif ($user->hasRole('teacher')) {
                    return redirect()->route('teacher.dashboard');
                } elseif ($user->hasRole('student')) {
                    return redirect()->route('student.dashboard');
                } elseif ($user->hasRole(['company-admin', 'company-mentor'])) {
                    return redirect()->route('company.dashboard');
                }
            }
        }

        return $next($request);
    }
}
