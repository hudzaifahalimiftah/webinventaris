<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Lokasi – Lantai | Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet"/>
</head>
<body class="h-full bg-slate-50 font-sans flex items-start justify-center py-12 px-4">

<div class="w-full max-w-xl">

    {{-- Progress bar --}}
    <div class="mb-8">
        <p class="text-xs text-slate-500 mb-2 text-center">Langkah 2 dari 3 — Setup Lokasi Departemen</p>
        <div class="flex gap-2">
            <div class="flex-1 h-2 rounded-full bg-primary-600"></div>
            <div class="flex-1 h-2 rounded-full bg-primary-600"></div>
            <div class="flex-1 h-2 rounded-full bg-slate-200"></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-8">
        <div class="mb-6">
            <p class="text-xs text-slate-400 mb-1">{{ $gedung->nama_gedung }}</p>
            <h2 class="text-xl font-bold text-slate-800">Tambah Lantai</h2>
            <p class="text-sm text-slate-500 mt-1">
                Lantai berapa saja yang ada di gedung ini? Tambahkan minimal satu lantai.
            </p>
        </div>

        @if(session('sukses'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-700">
                {{ session('sukses') }}
            </div>
        @endif

        {{-- Daftar lantai yang sudah ditambah --}}
        @if($lantaiAda->isNotEmpty())
        <div class="mb-5">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-2">Lantai sudah ditambahkan:</p>
            <div class="space-y-1.5">
                @foreach($lantaiAda->sortBy('urutan') as $lt)
                <div class="flex items-center justify-between px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <span class="font-medium text-slate-700">{{ $lt->nama_lantai }}</span>
                    <span class="text-xs text-slate-400">Urutan {{ $lt->urutan }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Form tambah lantai --}}
        <form method="POST" action="{{ route('onboarding.lantai.simpan', $gedung->id_gedung) }}" class="space-y-4 mb-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="nama_lantai" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Nama Lantai <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_lantai" name="nama_lantai"
                           value="{{ old('nama_lantai') }}"
                           placeholder="contoh: Lantai 1, Basement"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                                  @error('nama_lantai') border-red-300 bg-red-50 @enderror">
                    @error('nama_lantai')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="urutan" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Urutan <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="urutan" name="urutan"
                           value="{{ old('urutan', $lantaiAda->count() + 1) }}"
                           min="1"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                                  @error('urutan') border-red-300 bg-red-50 @enderror">
                    @error('urutan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <button type="submit"
                    class="w-full bg-slate-700 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                + Tambah Lantai
            </button>
        </form>

        {{-- Lanjut ke ruangan — hanya jika sudah ada lantai --}}
        @if($lantaiAda->isNotEmpty())
        <form method="POST" action="{{ route('onboarding.lantai.lanjut', $gedung->id_gedung) }}" class="space-y-3">
            @csrf
            <p class="text-sm font-medium text-slate-700">Pilih lantai untuk ditambahkan ruangan:</p>
            <select name="id_lantai"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                           @error('id_lantai') border-red-300 bg-red-50 @enderror">
                @foreach($lantaiAda->sortBy('urutan') as $lt)
                    <option value="{{ $lt->id_lantai }}">{{ $lt->nama_lantai }}</option>
                @endforeach
            </select>
            @error('id_lantai')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
            <button type="submit"
                    class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                Lanjut → Tambah Ruangan
            </button>
        </form>
        @endif
    </div>

    {{-- Kembali & Lewati --}}
    <div class="mt-4 flex items-center justify-between text-sm">
        <a href="{{ route('onboarding.gedung') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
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
