<?php

namespace App\Http\Middleware;

use App\Models\Departemen;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekSetupLokasi
{
    /**
     * Jika admin_departemen belum menyelesaikan setup lokasi (gedung/lantai/ruangan),
     * paksa redirect ke wizard onboarding.
     *
     * Dikecualikan:
     *   - semua route onboarding.*
     *   - logout
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user &&
            $user->peran === 'admin_departemen' &&
            $user->id_departemen
        ) {
            $dept = Departemen::find($user->id_departemen);

            if (
                $dept &&
                $dept->perluSetupLokasi() &&
                ! $request->routeIs('onboarding.*', 'logout', 'lengkapi-email.*', 'profile.*')
            ) {
                return redirect()->route('onboarding.gedung');
            }
        }

        return $next($request);
    }
}
