<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
</head>
<body class="h-full bg-primary-700 flex items-center justify-center p-4 font-sans">

<div class="w-full max-w-md">
    {{-- Card --}}
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-8 text-center">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h3a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h3a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
            </div>
            <h1 class="text-white text-xl font-bold">Ar Rahman Islamic Center</h1>
            <p class="text-primary-200 text-sm mt-1">Sistem Inventaris Multi-Departemen</p>
        </div>

        {{-- Form --}}
        <div class="px-8 py-8">
            <h2 class="text-slate-800 font-semibold text-lg mb-6">Masuk ke Akun Anda</h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Username
                    </label>
                    <input
                        id="username" name="username" type="text"
                        value="{{ old('username') }}"
                        required autofocus autocomplete="username"
                        placeholder="Masukkan username Anda"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800
                               placeholder-slate-400 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                               transition-all @error('username') border-red-400 bg-red-50 @enderror"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <input
                        id="password" name="password" type="password"
                        required autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800
                               placeholder-slate-400 text-sm
                               focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                               transition-all @error('password') border-red-400 bg-red-50 @enderror"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                               class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-sm text-slate-600">Ingat saya</span>
                    </label>
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-primary-600 hover:text-primary-800 hover:underline transition-colors">
                        Lupa kata sandi?
                    </a>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4
                           rounded-xl transition-colors duration-200 text-sm shadow-sm hover:shadow-md">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-400">
                Sistem inventaris untuk internal Ar Rahman Islamic Center.
            </p>
        </div>
    </div>

    <p class="text-center text-primary-300 text-xs mt-6">
        &copy; {{ date('Y') }} Yayasan Generasi Cerdas Akhlak Mulia
    </p>
</div>

</body>
</html>
