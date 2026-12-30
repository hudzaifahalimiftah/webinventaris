@extends('layouts.app')
@section('title', 'Edit Gedung')
@section('page-title', 'Edit Gedung')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.gedung.update', $gedung->id_gedung) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Lembaga <span class="text-red-500">*</span></label>
                <select name="id_entitas" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                    @foreach($entitas as $e)
                        <option value="{{ $e->id_entitas }}" {{ $gedung->id_entitas==$e->id_entitas?'selected':'' }}>{{ $e->nama_entitas }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Gedung <span class="text-red-500">*</span></label>
                <input type="text" name="nama_gedung" value="{{ old('nama_gedung', $gedung->nama_gedung) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
            <div class="flex gap-3 justify-end pt-2">
                <a href="{{ route('admin.gedung.show', $gedung->id_gedung) }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
