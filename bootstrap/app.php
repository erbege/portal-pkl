<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(fn(Illuminate\Http\Request $request) => route('login'));

        $middleware->redirectUsersTo(function (Illuminate\Http\Request $request) {
            $user = Illuminate\Support\Facades\Auth::user();

            if ($user?->hasRole('student')) {
                return route('student.dashboard');
            }

            if ($user?->hasRole('teacher')) {
                return route('teacher.dashboard');
            }

            if ($user?->hasRole('school-admin')) {
                return route('school.dashboard');
            }

            if ($user?->hasRole('admin')) {
                return route('admin.dashboard');
            }

            if ($user?->hasRole(['company-admin', 'company-mentor'])) {
                return route('company.dashboard');
            }

            return route('dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
