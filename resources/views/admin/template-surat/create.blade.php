@extends('layouts.app')
@section('title', 'Tambah Template Surat')
@section('page-title', 'Tambah Template Surat')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <div class="mb-5">
            <h2 class="font-semibold text-slate-800">Form Template Surat</h2>
            <p class="text-sm text-slate-500 mt-1">Isi konten HTML kop surat. Gunakan HTML sederhana — akan dirender di PDF via DomPDF.</p>
        </div>
        <form method="POST" action="{{ route('admin.template-surat.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Lembaga <span class="text-red-500">*</span></label>
                    <select name="id_entitas" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="">-- Pilih Lembaga --</option>
                        @foreach($entitas as $e)
                            <option value="{{ $e->id_entitas }}" {{ old('id_entitas')==$e->id_entitas?'selected':'' }}>{{ $e->nama_entitas }}</option>
                        @endforeach
                    </select>
                    @error('id_entitas')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Surat <span class="text-red-500">*</span></label>
                    <select name="jenis_surat" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="peminjaman" {{ old('jenis_surat')=='peminjaman'?'selected':'' }}>Surat Peminjaman</option>
                        <option value="berita_acara_mutasi" {{ old('jenis_surat')=='berita_acara_mutasi'?'selected':'' }}>Berita Acara Mutasi</option>
                        <option value="berita_acara_penghapusan" {{ old('jenis_surat')=='berita_acara_penghapusan'?'selected':'' }}>Berita Acara Penghapusan</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Template <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_template" value="{{ old('nama_template') }}" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                        placeholder="Contoh: Kop Surat SAQ">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Konten Kop Surat (HTML) <span class="text-red-500">*</span></label>
                    <textarea name="konten_template" rows="10" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none font-mono resize-y"
                        placeholder="<div class='kop'>&#10;  <h1>Nama Entitas</h1>&#10;  <p>Alamat Entitas</p>&#10;</div>">{{ old('konten_template') }}</textarea>
                    <p class="text-xs text-slate-400 mt-1">HTML ini akan ditampilkan sebagai kop surat di bagian atas PDF. Gunakan inline style untuk styling.</p>
                </div>
            </div>
            <div class="flex gap-3 justify-end pt-2">
                <a href="{{ route('admin.template-surat.index') }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan Template</button>
            </div>
        </form>
    </div>
</div>
@endsection
