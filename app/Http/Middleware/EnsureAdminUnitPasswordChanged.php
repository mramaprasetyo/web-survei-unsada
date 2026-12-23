<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminUnitPasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Pengguna selain Admin Unit tidak terkena pembatasan.
        if (!$user || $user->role !== 'admin_unit') {
            return $next($request);
        }

        // Jika password sementara sudah diganti, lanjutkan.
        if (!$user->must_change_password) {
            return $next($request);
        }

        // Izinkan halaman ganti password dan proses penyimpanannya.
        if ($request->routeIs(
            'admin-unit.password.change',
            'admin-unit.password.update',
            'logout'
        )) {
            return $next($request);
        }

        // Selain itu, wajib menuju halaman ganti password.
        return redirect()->route('admin-unit.password.change');
    }
}
