@extends('layouts.app')
@section('title', 'Edit Lantai')
@section('page-title', 'Edit Lantai')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <p class="text-sm text-slate-500 mb-5">Gedung: <strong>{{ $lantai->gedung->nama_gedung }}</strong></p>
        <form method="POST" action="{{ route('admin.lantai.update', $lantai->id_lantai) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lantai</label>
                <input type="text" name="nama_lantai" value="{{ old('nama_lantai', $lantai->nama_lantai) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="urutan" value="{{ old('urutan', $lantai->urutan) }}" required min="1"
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
            <div class="flex gap-3 justify-end">
                <a href="{{ route('admin.gedung.show', $lantai->id_gedung) }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
