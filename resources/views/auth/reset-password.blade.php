<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
</head>
<body class="h-full bg-primary-700 flex items-center justify-center p-4 font-sans">

<div class="w-full max-w-md">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-8 text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h1 class="text-white text-xl font-bold">Reset Kata Sandi</h1>
            <p class="text-primary-200 text-sm mt-1">Ar Rahman Islamic Center</p>
        </div>

        {{-- Form --}}
        <div class="px-8 py-8">
            <p class="text-sm text-slate-600 mb-6">
                Buat kata sandi baru untuk akun Anda.
            </p>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- Email (read-only, sudah terisi dari link) --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Alamat Email
                    </label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email', $request->email) }}"
                           required autofocus autocomplete="username"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-100 text-slate-600
                                  text-sm focus:outline-none cursor-not-allowed @error('email') border-red-400 @enderror"
                           readonly>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Baru --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Kata Sandi Baru <span class="text-red-500">*</span>
                    </label>
                    <input id="password" name="password" type="password"
                           required autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800
                                  placeholder-slate-400 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                                  transition-all @error('password') border-red-400 bg-red-50 @enderror">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           required autocomplete="new-password"
                           placeholder="Ulangi kata sandi baru"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800
                                  placeholder-slate-400 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                                  transition-all @error('password_confirmation') border-red-400 bg-red-50 @enderror">
                    @error('password_confirmation')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4
                           rounded-xl transition-colors duration-200 text-sm shadow-sm hover:shadow-md">
                    Simpan Kata Sandi Baru
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}"
                   class="text-sm text-primary-600 hover:text-primary-800 hover:underline transition-colors">
                    ← Kembali ke halaman login
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
