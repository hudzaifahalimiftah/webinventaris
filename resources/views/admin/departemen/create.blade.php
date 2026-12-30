@extends('layouts.app')

@section('page-title', 'Tambah Departemen')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.departemen.index') }}"
           class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Tambah Departemen</h2>
            <p class="text-sm text-slate-500 mt-0.5">Tambahkan departemen baru beserta akun Admin-nya</p>
        </div>
    </div>
</div>

<div class="max-w-2xl space-y-4">

    {{-- Info box --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex gap-3">
        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div class="text-sm text-blue-800">
            <p class="font-medium mb-1">Akun Admin Departemen Otomatis Dibuat</p>
            <p>Tentukan username untuk akun Admin Departemen. Sistem akan membuat akun login dengan username tersebut dan password awal <strong>password123</strong> — sampaikan ke admin yang bersangkutan untuk segera menggantinya.</p>
            <p class="mt-1 text-blue-600">Admin Departemen akan diminta mengisi email Gmail-nya saat pertama kali login.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.departemen.store') }}" class="space-y-5">
            @csrf

            {{-- Entitas --}}
            <div>
                <label for="id_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Lembaga <span class="text-red-500">*</span>
                </label>
                <select id="id_entitas" name="id_entitas"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                               @error('id_entitas') border-red-300 bg-red-50 @enderror">
                    <option value="">-- Pilih Lembaga --</option>
                    @foreach($entitasList as $entitas)
                        <option value="{{ $entitas->id_entitas }}"
                                {{ old('id_entitas') === $entitas->id_entitas ? 'selected' : '' }}>
                            {{ $entitas->nama_entitas }} ({{ $entitas->jenis_entitas }})
                        </option>
                    @endforeach
                </select>
                @error('id_entitas')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kode Departemen --}}
            <div>
                <label for="kode_departemen" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kode Departemen <span class="text-red-500">*</span>
                </label>
                <input type="text" id="kode_departemen" name="kode_departemen"
                       value="{{ old('kode_departemen') }}"
                       placeholder="Contoh: SARPRAS atau IT-INFRA"
                       style="text-transform:uppercase"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                              @error('kode_departemen') border-red-300 bg-red-50 @enderror">
                <p class="mt-1 text-xs text-slate-400">Huruf, angka, dan tanda hubung saja. Contoh: KEUANGAN, SARPRAS, IT-INFRA</p>
                @error('kode_departemen')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Departemen --}}
            <div>
                <label for="nama_departemen" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Departemen <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_departemen" name="nama_departemen"
                       value="{{ old('nama_departemen') }}"
                       placeholder="Nama lengkap departemen"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                              @error('nama_departemen') border-red-300 bg-red-50 @enderror">
                @error('nama_departemen')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Username Admin Departemen --}}
            <div>
                <label for="username_admin" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Username Admin Departemen <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input type="text" id="username_admin" name="username_admin"
                           value="{{ old('username_admin') }}"
                           placeholder="contoh: admin.keuangan.amw"
                           autocomplete="off"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500
                                  @error('username_admin') border-red-300 bg-red-50 @enderror">
                </div>
                <p class="mt-1 text-xs text-slate-400">
                    Bebas diisi (bukan harus email). Hanya huruf, angka, titik, dan underscore. Contoh: <code class="bg-slate-100 px-1 rounded">admin.keuangan</code>
                </p>
                @error('username_admin')
                    <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">
                    Simpan & Buat Akun
                </button>
                <a href="{{ route('admin.departemen.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
