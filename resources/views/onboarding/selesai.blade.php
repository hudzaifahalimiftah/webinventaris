<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Selesai | Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet"/>
</head>
<body class="h-full bg-primary-700 flex items-center justify-center p-4 font-sans">

<div class="w-full max-w-md text-center">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-8 py-10">
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-white text-2xl font-bold">Setup Selesai!</h1>
            <p class="text-emerald-100 text-sm mt-1">Departemen {{ $dept->nama_departemen }} siap digunakan</p>
        </div>

        <div class="px-8 py-8">
            <p class="text-slate-600 text-sm mb-6">
                Lokasi departemen Anda sudah terdaftar. Sekarang Anda bisa mulai mengelola aset inventaris.
            </p>

            <div class="space-y-3">
                <a href="{{ route('departemen.dashboard') }}"
                   class="block w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors">
                    Masuk ke Dashboard
                </a>
                <a href="{{ route('departemen.aset.create') }}"
                   class="block w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-3 rounded-xl text-sm transition-colors">
                    Langsung Input Aset Pertama
                </a>
            </div>
        </div>
    </div>

    <p class="text-center text-primary-300 text-xs mt-6">
        &copy; {{ date('Y') }} Yayasan Generasi Cerdas Akhlak Mulia
    </p>
</div>

</body>
</html>
