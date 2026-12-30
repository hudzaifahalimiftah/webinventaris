<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Lokasi – Ruangan | Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet"/>
</head>
<body class="h-full bg-slate-50 font-sans flex items-start justify-center py-12 px-4">

<div class="w-full max-w-xl">

    {{-- Progress bar --}}
    <div class="mb-8">
        <p class="text-xs text-slate-500 mb-2 text-center">Langkah 3 dari 3 — Setup Lokasi Departemen</p>
        <div class="flex gap-2">
            <div class="flex-1 h-2 rounded-full bg-primary-600"></div>
            <div class="flex-1 h-2 rounded-full bg-primary-600"></div>
            <div class="flex-1 h-2 rounded-full bg-primary-600"></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-8">
        <div class="mb-6">
            <p class="text-xs text-slate-400 mb-1">
                {{ $lantai->gedung->nama_gedung }} › {{ $lantai->nama_lantai }}
            </p>
            <h2 class="text-xl font-bold text-slate-800">Tambah Ruangan</h2>
            <p class="text-sm text-slate-500 mt-1">
                Tambahkan ruangan yang dimiliki/digunakan oleh <strong>{{ $dept->nama_departemen }}</strong> di lantai ini.
                Anda bisa tambah lebih dari satu.
            </p>
        </div>

        @if(session('sukses'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-700">
                {{ session('sukses') }}
            </div>
        @endif

        {{-- Daftar ruangan yang sudah ditambah --}}
        @if($ruanganAda->isNotEmpty())
        <div class="mb-5">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-2">Ruangan sudah ditambahkan:</p>
            <div class="space-y-1.5">
                @foreach($ruanganAda as $r)
                <div class="flex items-center px-4 py-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-sm">
                    <svg class="w-4 h-4 text-emerald-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium text-slate-700">{{ $r->nama_ruangan }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Form tambah ruangan --}}
        <form method="POST" action="{{ route('onboarding.ruangan.simpan', $lantai->id_lantai) }}" class="space-y-4 mb-5">
            @csrf
            <div>
                <label for="nama_ruangan" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Ruangan <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_ruangan" name="nama_ruangan"
                       value="{{ old('nama_ruangan') }}"
                       placeholder="contoh: Ruang Rapat, Lab Komputer, Gudang"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                              @error('nama_ruangan') border-red-300 bg-red-50 @enderror">
                @error('nama_ruangan')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="w-full bg-slate-700 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                + Tambah Ruangan
            </button>
        </form>

        {{-- Selesai --}}
        @if($ruanganAda->isNotEmpty())
        <form method="POST" action="{{ route('onboarding.selesai') }}">
            @csrf
            <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 rounded-xl text-sm transition-colors">
                Selesai, Masuk ke Dashboard →
            </button>
        </form>
        @endif
    </div>

    {{-- Kembali & Lewati --}}
    <div class="mt-4 flex items-center justify-between text-sm">
        <a href="{{ route('onboarding.lantai', $lantai->id_gedung) }}"
           class="text-slate-400 hover:text-slate-600 transition-colors">
            ← Kembali
        </a>
        <form method="POST" action="{{ route('onboarding.lewati') }}">
            @csrf
            <button type="submit" class="text-slate-400 hover:text-slate-600 transition-colors">
                Lewati, atur nanti →
            </button>
        </form>
    </div>

</div>
</body>
</html>
