@extends('layouts.app')
@section('title', 'Edit Sumber Aset')
@section('page-title', 'Edit Sumber Aset')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.sumber-aset.update', $sumberAset->id_sumber_aset) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Sumber Aset</label>
                <input type="text" name="nama_sumber_aset" value="{{ old('nama_sumber_aset', $sumberAset->nama_sumber_aset) }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                @error('nama_sumber_aset')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3 justify-end">
                <a href="{{ route('admin.sumber-aset.index') }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
