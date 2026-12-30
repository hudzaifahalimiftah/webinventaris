@extends('layouts.app')

@section('page-title', 'Edit Lembaga')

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
            <h2 class="text-xl font-bold text-slate-800">Edit Lembaga</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $entitas->nama_entitas }}</p>
        </div>
    </div>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.entitas.update', $entitas->id_entitas) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Kode Entitas --}}
            <div class="mb-4">
                <label for="kode_entitas" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Kode Lembaga <span class="text-red-500">*</span>
                </label>
                <input type="text" id="kode_entitas" name="kode_entitas"
                       value="{{ old('kode_entitas', $entitas->kode_entitas) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('kode_entitas') ? 'border-red-300 bg-red-50' : '' }}">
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
                       value="{{ old('nama_entitas', $entitas->nama_entitas) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent {{ $errors->has('nama_entitas') ? 'border-red-300 bg-red-50' : '' }}">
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
                    <option value="pendidikan" {{ old('jenis_entitas', $entitas->jenis_entitas)==='pendidikan'?'selected':'' }}>Pendidikan</option>
                    <option value="pt"         {{ old('jenis_entitas', $entitas->jenis_entitas)==='pt'        ?'selected':'' }}>PT / Badan Usaha</option>
                    <option value="toko"       {{ old('jenis_entitas', $entitas->jenis_entitas)==='toko'      ?'selected':'' }}>Toko</option>
                    <option value="yayasan"    {{ old('jenis_entitas', $entitas->jenis_entitas)==='yayasan'   ?'selected':'' }}>Yayasan</option>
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
                       value="{{ old('induk_direktorat', $entitas->induk_direktorat) }}"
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
                          placeholder="Alamat entitas (opsional)">{{ old('alamat', $entitas->alamat) }}</textarea>
                @if($errors->has('alamat'))
                    <p class="mt-1.5 text-xs text-red-600">{{ $errors->first('alamat') }}</p>
                @endif
            </div>

            {{-- Upload Logo Entitas --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Logo Lembaga
                    <span class="text-xs font-normal text-slate-400 ml-1">(JPG/PNG/WebP, maks. 2MB)</span>
                </label>

                {{-- Logo saat ini --}}
                @if($entitas->logo)
                <div class="flex items-center gap-4 mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200">
                    <img src="{{ $entitas->logo_url }}"
                         alt="Logo {{ $entitas->nama_entitas }}"
                         class="w-16 h-16 object-contain rounded-lg border border-slate-200 bg-white p-1">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-700">Logo aktif</p>
                        <p class="text-xs text-slate-400 truncate">{{ basename($entitas->logo) }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.entitas.logo.hapus', $entitas->id_entitas) }}"
                          onsubmit="return confirm('Hapus logo ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs text-red-600 hover:text-red-800 border border-red-200 hover:border-red-300 px-3 py-1.5 rounded-lg transition-colors">
                            Hapus Logo
                        </button>
                    </form>
                </div>
                @else
                <div class="mb-3 flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                    {{-- Placeholder inisial --}}
                    <div class="w-16 h-16 rounded-xl bg-primary-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-primary-700 font-bold text-xl">{{ $entitas->inisial }}</span>
                    </div>
                    <p class="text-sm text-slate-400">Belum ada logo. Upload logo di bawah ini.</p>
                </div>
                @endif

                <input type="file" name="logo" id="logo" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-sm text-slate-600 border border-slate-200 rounded-xl px-3 py-2.5 bg-white
                              file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0
                              file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700
                              hover:file:bg-primary-100 transition-colors
                              @error('logo') border-red-300 @enderror">
                @error('logo')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-xs text-slate-400">
                    {{ $entitas->logo ? 'Upload file baru untuk mengganti logo yang ada.' : 'Rekomendasi: gambar persegi, minimal 200×200px, format PNG transparan.' }}
                </p>
            </div>

            {{-- Status Aktif --}}
            <div class="mb-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="status_aktif" value="1"
                           {{ old('status_aktif', $entitas->status_aktif) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    <span class="text-sm font-medium text-slate-700">Status Aktif</span>
                </label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors">
                    Simpan Perubahan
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
