<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Email – Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
</head>
<body class="h-full bg-primary-700 flex items-center justify-center p-4 font-sans">

<div class="w-full max-w-md">
    {{-- Card --}}
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-8 py-8 text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h1 class="text-white text-xl font-bold">Lengkapi Email Anda</h1>
            <p class="text-amber-100 text-sm mt-1">Satu langkah lagi sebelum masuk ke sistem</p>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">

            {{-- Info box --}}
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-6">
                <p class="text-sm font-semibold text-amber-800 mb-2">Mengapa email diperlukan?</p>
                <ul class="text-sm text-amber-700 space-y-1.5 list-none">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Untuk menerima link <strong>reset password</strong> jika Anda lupa kata sandi</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Untuk menerima <strong>notifikasi penting</strong> terkait pengajuan dan verifikasi aset</span>
                    </li>
                </ul>
                <p class="text-xs text-amber-600 mt-3">Gunakan alamat Gmail pribadi yang aktif dan hanya Anda yang bisa mengaksesnya.</p>
            </div>

            <p class="text-slate-700 font-medium mb-1">
                Halo, <span class="text-primary-700">{{ Auth::user()->nama_lengkap }}</span>
            </p>
            <p class="text-sm text-slate-500 mb-6">
                Akun Anda belum memiliki email. Isi alamat Gmail di bawah untuk melanjutkan.
            </p>

            <form method="POST" action="{{ route('lengkapi-email.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Alamat Gmail <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input
                            id="email" name="email" type="email"
                            value="{{ old('email') }}"
                            required autofocus autocomplete="email"
                            placeholder="nama@gmail.com"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800
                                   placeholder-slate-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                                   transition-all @error('email') border-red-400 bg-red-50 @enderror"
                        >
                    </div>
                    <p class="mt-1 text-xs text-slate-400">
                        Harus alamat Gmail asli (<code class="bg-slate-100 px-1 rounded">@gmail.com</code>)
                    </p>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4
                           rounded-xl transition-colors duration-200 text-sm shadow-sm hover:shadow-md">
                    Simpan & Lanjutkan ke Dashboard
                </button>
            </form>

            {{-- Logout --}}
            <div class="mt-4 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-slate-400 hover:text-slate-600 transition-colors">
                        Keluar dan login dengan akun lain
                    </button>
                </form>
            </div>
        </div>
    </div>

    <p class="text-center text-primary-300 text-xs mt-6">
        &copy; {{ date('Y') }} Yayasan Generasi Cerdas Akhlak Mulia
    </p>
</div>

</body>
</html>
