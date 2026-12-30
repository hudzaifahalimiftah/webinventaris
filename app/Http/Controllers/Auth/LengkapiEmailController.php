<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LengkapiEmailController extends Controller
{
    /**
     * Tampilkan form pengisian email pertama kali.
     * Jika email sudah terverifikasi, langsung ke dashboard.
     */
    public function show(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->perluLengkapiEmail()) {
            return $this->redirectDashboard();
        }

        return view('auth.lengkapi-email');
    }

    /**
     * Simpan email Gmail yang diisi pengguna.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Kalau sudah punya email, tidak perlu akses halaman ini lagi
        if (! $user->perluLengkapiEmail()) {
            return $this->redirectDashboard();
        }

        $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                'unique:pengguna,email',
                'regex:/^[a-zA-Z0-9._%+\-]+@gmail\.com$/i',
            ],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email ini sudah digunakan oleh akun lain.',
            'email.regex'    => 'Email harus menggunakan alamat Gmail (contoh: nama@gmail.com).',
        ]);

        $user->update([
            'email'               => strtolower($request->email),
            'email_terverifikasi' => true,
        ]);

        // Jika admin departemen, arahkan ke wizard setup lokasi
        if ($user->peran === 'admin_departemen' && $user->departemen?->perluSetupLokasi()) {
            return redirect()->route('onboarding.gedung')
                ->with('sukses', 'Email berhasil disimpan. Yuk lengkapi data lokasi departemen Anda!');
        }

        return $this->redirectDashboard()
            ->with('sukses', 'Email berhasil disimpan. Selamat datang!');
    }

    /**
     * Redirect ke dashboard sesuai peran.
     */
    private function redirectDashboard(): RedirectResponse
    {
        $peran = Auth::user()->peran;

        if ($peran === 'admin_support') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('departemen.dashboard');
    }
}
