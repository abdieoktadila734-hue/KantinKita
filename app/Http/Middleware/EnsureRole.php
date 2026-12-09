<?php

namespace App\Http\Middleware;

use App\Models\PengelolaKantin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pastikan pengguna terautentikasi pada salah satu guard peran yang diizinkan.
     * Contoh penggunaan: middleware('role:admin') atau middleware('role:pengelola').
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $validGuards = ['admin', 'pengelola', 'murid'];
        $allowedRoles = array_values(array_intersect($roles, $validGuards));

        foreach ($allowedRoles as $role) {
            if (Auth::guard($role)->check()) {
                $user = Auth::guard($role)->user();

                // Tolak pengelola berstatus nonaktif meski masih memiliki sesi login
                if ($role === 'pengelola' && $user instanceof PengelolaKantin && $user->status !== 'aktif') {
                    Auth::guard('pengelola')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')
                        ->with('error', 'Akun pengelola Anda sedang nonaktif. Silakan hubungi administrator sekolah.');
                }

                Auth::shouldUse($role);

                return $next($request);
            }
        }

        // Jika login di guard lain (akses lintas peran), berikan 403 yang rapi
        foreach ($validGuards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Guest (belum login): kembalikan 401 untuk API/AJAX atau redirect ke halaman login
        if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Anda tidak memiliki izin untuk mengakses halaman atau aksi ini.',
                    ], 403);
                }

                abort(403, 'Anda tidak memiliki izin untuk mengakses halaman peran lain.');
            }
        }

        // Guest (belum login): kembalikan 401 untuk API/AJAX atau redirect ke halaman login
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Silakan masuk terlebih dahulu.'], 401);
        }

        return redirect()->route('login')
            ->with('info', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
    }
}

