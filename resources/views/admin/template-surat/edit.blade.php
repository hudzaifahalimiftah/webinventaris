@extends('layouts.app')
@section('title', 'Edit Template Surat')
@section('page-title', 'Edit Template Surat')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.template-surat.update', $template->id_template) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Lembaga <span class="text-red-500">*</span></label>
                    <select name="id_entitas" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        @foreach($entitas as $e)
                            <option value="{{ $e->id_entitas }}" {{ $template->id_entitas==$e->id_entitas?'selected':'' }}>{{ $e->nama_entitas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Surat <span class="text-red-500">*</span></label>
                    <select name="jenis_surat" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                        <option value="peminjaman" {{ $template->jenis_surat=='peminjaman'?'selected':'' }}>Surat Peminjaman</option>
                        <option value="berita_acara_mutasi" {{ $template->jenis_surat=='berita_acara_mutasi'?'selected':'' }}>Berita Acara Mutasi</option>
                        <option value="berita_acara_penghapusan" {{ $template->jenis_surat=='berita_acara_penghapusan'?'selected':'' }}>Berita Acara Penghapusan</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Template</label>
                    <input type="text" name="nama_template" value="{{ old('nama_template', $template->nama_template) }}" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Konten Kop Surat (HTML)</label>
                    <textarea name="konten_template" rows="12" required
                        class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none font-mono resize-y">{{ old('konten_template', $template->konten_template) }}</textarea>
                </div>
            </div>
            <div class="flex gap-3 justify-end pt-2">
                <a href="{{ route('admin.template-surat.index') }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
