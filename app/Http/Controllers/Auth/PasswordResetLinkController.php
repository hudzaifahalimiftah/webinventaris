<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * Alur: pengguna memasukkan username → sistem cari email Gmail yang terhubung
     * ke username tersebut → kirim link reset ke email itu.
     *
     * Jika akun belum punya email (email masih null), beri tahu pengguna
     * untuk menghubungi Admin Support.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
        ]);

        // Cari akun berdasarkan username
        $pengguna = Pengguna::where('username', $request->string('username'))->first();

        // Jika username tidak ditemukan — respons generik agar tidak bocorkan info akun
        if (! $pengguna) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username tidak ditemukan.']);
        }

        // Jika akun belum punya email, tidak bisa kirim reset link
        if (empty($pengguna->email)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun ini belum memiliki email yang terdaftar. Hubungi Admin Support untuk mereset kata sandi Anda.']);
        }

        // Kirim reset link ke email yang terdaftar pada akun tersebut
        $status = Password::sendResetLink(['email' => $pengguna->email]);

        if ($status === Password::RESET_LINK_SENT) {
            // Sembunyikan alamat email lengkap — tampilkan sebagian saja (privasi)
            $emailSamarkan = $this->samarkanEmail($pengguna->email);
            return back()->with('status', "Link reset password telah dikirim ke {$emailSamarkan}.");
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => __($status)]);
    }

    /**
     * Samarkan email untuk ditampilkan ke pengguna.
     * Contoh: nama@gmail.com → n***@gmail.com
     */
    private function samarkanEmail(string $email): string
    {
        [$lokal, $domain] = explode('@', $email);
        $samar = substr($lokal, 0, 1) . str_repeat('*', max(1, strlen($lokal) - 1));
        return $samar . '@' . $domain;
    }
}
