<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password – Inventaris Ar Rahman</title>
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
                          d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h1 class="text-white text-xl font-bold">Lupa Kata Sandi</h1>
            <p class="text-primary-200 text-sm mt-1">Ar Rahman Islamic Center</p>
        </div>

        {{-- Form --}}
        <div class="px-8 py-8">
            <p class="text-sm text-slate-600 mb-6">
                Masukkan <strong>username</strong> akun Anda. Sistem akan mengirimkan link reset kata sandi ke Gmail yang terdaftar pada akun tersebut.
            </p>

            {{-- Status kirim email --}}
            @if(session('status'))
                <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Username
                    </label>
                    <input id="username" name="username" type="text"
                           value="{{ old('username') }}"
                           required autofocus autocomplete="username"
                           placeholder="Masukkan username Anda"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-800
                                  placeholder-slate-400 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                                  transition-all @error('username') border-red-400 bg-red-50 @enderror">
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-400">Link reset akan dikirim ke Gmail yang terdaftar pada akun ini.</p>
                </div>

                <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4
                           rounded-xl transition-colors duration-200 text-sm shadow-sm hover:shadow-md">
                    Kirim Link Reset Password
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
