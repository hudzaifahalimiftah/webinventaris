<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Lokasi – Gedung | Inventaris Ar Rahman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet"/>
</head>
<body class="h-full bg-slate-50 font-sans flex items-start justify-center py-12 px-4">

<div class="w-full max-w-xl">

    {{-- Progress bar --}}
    <div class="mb-8">
        <p class="text-xs text-slate-500 mb-2 text-center">Langkah 1 dari 3 — Setup Lokasi Departemen</p>
        <div class="flex gap-2">
            <div class="flex-1 h-2 rounded-full bg-primary-600"></div>
            <div class="flex-1 h-2 rounded-full bg-slate-200"></div>
            <div class="flex-1 h-2 rounded-full bg-slate-200"></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-8">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-800">Pilih atau Tambah Gedung</h2>
            <p class="text-sm text-slate-500 mt-1">
                Departemen <strong>{{ $dept->nama_departemen }}</strong> beroperasi di gedung mana?
                Pilih gedung yang sudah ada, atau tambahkan baru.
            </p>
        </div>

        @if(session('sukses'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-700">
                {{ session('sukses') }}
            </div>
        @endif

        {{-- Pilih gedung yang sudah ada --}}
        @if($gedungAda->isNotEmpty())
        <div class="mb-6">
            <p class="text-sm font-medium text-slate-700 mb-3">Gedung yang sudah terdaftar:</p>
            <form method="POST" action="{{ route('onboarding.gedung.pilih') }}">
                @csrf
                <div class="space-y-2 mb-4 max-h-48 overflow-y-auto">
                    @foreach($gedungAda as $g)
                    <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 has-[:checked]:border-primary-400 has-[:checked]:bg-primary-50 transition-colors">
                        <input type="radio" name="id_gedung" value="{{ $g->id_gedung }}"
                               class="text-primary-600 focus:ring-primary-500">
                        <div>
                            <span class="text-sm font-medium text-slate-800">{{ $g->nama_gedung }}</span>
                            @if($g->entitas)
                                <span class="text-xs text-slate-400 ml-1">({{ $g->entitas->nama_entitas }})</span>
                            @endif
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('id_gedung')
                    <p class="text-xs text-red-500 mb-2">{{ $message }}</p>
                @enderror
                <button type="submit"
                        class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                    Pilih Gedung Ini →
                </button>
            </form>
        </div>

        <div class="relative flex items-center my-5">
            <div class="flex-1 border-t border-slate-200"></div>
            <span class="px-3 text-xs text-slate-400 bg-white">atau tambah gedung baru</span>
            <div class="flex-1 border-t border-slate-200"></div>
        </div>
        @endif

        {{-- Tambah gedung baru --}}
        <form method="POST" action="{{ route('onboarding.gedung.simpan') }}" class="space-y-4">
            @csrf

            <div>
                <label for="id_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Lembaga <span class="text-red-500">*</span>
                </label>
                <select id="id_entitas" name="id_entitas"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                               @error('id_entitas') border-red-300 bg-red-50 @enderror">
                    <option value="">-- Pilih Lembaga --</option>
                    @foreach($entitas as $e)
                        <option value="{{ $e->id_entitas }}" {{ old('id_entitas') == $e->id_entitas ? 'selected' : '' }}>
                            {{ $e->nama_entitas }}
                        </option>
                    @endforeach
                </select>
                @error('id_entitas')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_gedung" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Gedung <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_gedung" name="nama_gedung"
                       value="{{ old('nama_gedung') }}"
                       placeholder="contoh: Gedung Utama, Gedung A"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                              @error('nama_gedung') border-red-300 bg-red-50 @enderror">
                @error('nama_gedung')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-slate-700 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                Tambah Gedung Baru →
            </button>
        </form>
    </div>

    {{-- Lewati --}}
    <form method="POST" action="{{ route('onboarding.lewati') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-slate-400 hover:text-slate-600 transition-colors">
            Lewati, atur lokasi nanti →
        </button>
    </form>

</div>
</body>
</html>
