@extends('layouts.app')
@section('title', 'Tambah Ruangan')
@section('page-title', 'Tambah Ruangan')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <p class="text-sm text-slate-500 mb-5">Lantai: <strong>{{ $lantai->nama_lantai }}</strong> – {{ $lantai->gedung->nama_gedung }}</p>
        <form method="POST" action="{{ route('admin.lantai.ruangan.store', $lantai->id_lantai) }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Ruangan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_ruangan" value="{{ old('nama_ruangan') }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                    placeholder="Contoh: Ruang Kelas 3A">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Departemen Pengelola <span class="text-red-500">*</span></label>
                <select name="id_departemen" required class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                    <option value="">-- Pilih Departemen --</option>
                    @foreach($departemen as $d)
                        <option value="{{ $d->id_departemen }}" {{ old('id_departemen')==$d->id_departemen?'selected':'' }}>
                            {{ $d->nama_departemen }} – {{ $d->entitas->kode_entitas ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 justify-end">
                <a href="{{ route('admin.lantai.show', $lantai->id_lantai) }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
