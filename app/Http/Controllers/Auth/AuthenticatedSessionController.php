<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * Redirect berdasarkan peran pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Catat waktu login terakhir
        $user->update(['terakhir_login' => now()]);

        // Jika admin_departemen dan email belum dilengkapi, paksa ke halaman lengkapi email
        if ($user->peran === 'admin_departemen' && $user->perluLengkapiEmail()) {
            return redirect()->route('lengkapi-email.show');
        }

        if ($user->peran === 'admin_support') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('departemen.dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
