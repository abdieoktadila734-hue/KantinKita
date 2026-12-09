<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Daftarin alias middleware 'role' buat ngecek peran user (admin, pengelola, murid)
        $middleware->alias([
            'role' => EnsureRole::class,
        ]);

        // Kalau belum login lempar ke /login; kalau udah login arahin ke dashboard masing-masing
        $middleware->redirectGuestsTo(fn () => route('login'));

        $middleware->redirectUsersTo(function () {
            if (Auth::guard('admin')->check()) {
                return route('admin.dashboard');
            }
            if (Auth::guard('pengelola')->check()) {
                return route('pengelola.dashboard');
            }
            if (Auth::guard('murid')->check()) {
                return route('murid.katalog');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Balikin error dalam format JSON kalau request-nya dari API atau AJAX
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
