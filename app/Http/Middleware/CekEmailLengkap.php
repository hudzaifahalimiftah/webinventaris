<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekEmailLengkap
{
    /**
     * Jika pengguna yang login adalah admin_departemen dan belum melengkapi email,
     * paksa redirect ke halaman "Lengkapi Email".
     *
     * Rute yang dikecualikan dari redirect ini:
     *   - lengkapi-email.show  (GET halaman isi email)
     *   - lengkapi-email.store (POST simpan email)
     *   - logout               (boleh logout kapan saja)
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user &&
            $user->peran === 'admin_departemen' &&
            $user->perluLengkapiEmail() &&
            ! $request->routeIs('lengkapi-email.*', 'logout')
        ) {
            return redirect()->route('lengkapi-email.show');
        }

        return $next($request);
    }
}
