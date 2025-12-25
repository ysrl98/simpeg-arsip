<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Ambil user yang sedang login
        $user = $request->user();

        // Cek apakah role user ada di dalam daftar role yang diizinkan
        if (! in_array($user->role, $roles)) {
            // Jika tidak boleh, lempar error 403 (Forbidden) atau redirect dashboard
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}   