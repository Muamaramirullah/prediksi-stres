<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Membatasi akses berdasarkan role pengguna.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {
        // Jika pengguna belum login, arahkan ke halaman login.
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Tolak akses jika role tidak sesuai.
        abort_unless(
            $request->user()->role === $role,
            403,
            'Anda tidak memiliki izin untuk mengakses halaman ini.'
        );

        return $next($request);
    }
}
