<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    /**
     * Periksa apakah user yang login memiliki peran yang diizinkan.
     *
     * Penggunaan di route: middleware('peran:admin_support')
     *                   atau middleware('peran:admin_support,admin_departemen')
     */
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if (!in_array($request->user()->peran, $peran)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
