@extends('layouts.app')

@section('page-title', 'Tambah Lembaga')

@section('content')
{{-- Page Header --}}
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.entitas.index') }}"
           class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-800">Tambah Lembaga</h2>
            <p class="text-sm text-slate-500 mt-0.5">Tambahkan lembaga / unit organisasi baru</p>
        </div>
    </div>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.entitas.store') }}">
            @csrf

            {{-- Kode Entitas --}}
            <div class="mb-4">
                <label for="kode_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kode Lembaga <span class="text-red-500">*</span>
                </label>
                <input type="text" id="kode_entitas" name="kode_entitas"
                       value="{{ old('kode_entitas') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('kode_entitas') ? 'border-red-300 bg-red-50' : '' }}"
                       placeholder="Contoh: DIRPST">
                @if($errors->has('kode_entitas'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('kode_entitas') }}</p>
                @endif
            </div>

            {{-- Nama Entitas --}}
            <div class="mb-4">
                <label for="nama_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Lembaga <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_entitas" name="nama_entitas"
                       value="{{ old('nama_entitas') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('nama_entitas') ? 'border-red-300 bg-red-50' : '' }}"
                       placeholder="Nama lengkap lembaga">
                @if($errors->has('nama_entitas'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('nama_entitas') }}</p>
                @endif
            </div>

            {{-- Jenis Entitas --}}
            <div class="mb-4">
                <label for="jenis_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Jenis Lembaga <span class="text-red-500">*</span>
                </label>
                <select id="jenis_entitas" name="jenis_entitas"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('jenis_entitas') ? 'border-red-300 bg-red-50' : '' }}">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="pendidikan" {{ old('jenis_entitas')==='pendidikan'?'selected':'' }}>Pendidikan</option>
                    <option value="pt"         {{ old('jenis_entitas')==='pt'        ?'selected':'' }}>PT / Badan Usaha</option>
                    <option value="toko"       {{ old('jenis_entitas')==='toko'      ?'selected':'' }}>Toko</option>
                    <option value="yayasan"    {{ old('jenis_entitas')==='yayasan'   ?'selected':'' }}>Yayasan</option>
                </select>
                @if($errors->has('jenis_entitas'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('jenis_entitas') }}</p>
                @endif
            </div>

            {{-- Induk Direktorat --}}
            <div class="mb-4">
                <label for="induk_direktorat" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Induk Direktorat
                </label>
                <input type="text" id="induk_direktorat" name="induk_direktorat"
                       value="{{ old('induk_direktorat') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('induk_direktorat') ? 'border-red-300 bg-red-50' : '' }}"
                       placeholder="Nama induk direktorat (opsional)">
                @if($errors->has('induk_direktorat'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('induk_direktorat') }}</p>
                @endif
            </div>

            {{-- Alamat --}}
            <div class="mb-4">
                <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Alamat
                </label>
                <textarea id="alamat" name="alamat" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('alamat') ? 'border-red-300 bg-red-50' : '' }}"
                          placeholder="Alamat entitas (opsional)">{{ old('alamat') }}</textarea>
                @if($errors->has('alamat'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('alamat') }}</p>
                @endif
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="status_aktif" value="1"
                           {{ old('status_aktif', '1') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    <span class="text-sm font-medium text-slate-700">Status Aktif</span>
                </label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Simpan Lembaga
                </button>
                <a href="{{ route('admin.entitas.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
