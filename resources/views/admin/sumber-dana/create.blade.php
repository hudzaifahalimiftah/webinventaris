@extends('layouts.app')
@section('title', 'Tambah Sumber Dana')
@section('page-title', 'Tambah Sumber Dana')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">
        <form method="POST" action="{{ route('admin.sumber-dana.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Sumber Dana <span class="text-red-500">*</span></label>
                <input type="text" name="nama_sumber_dana" value="{{ old('nama_sumber_dana') }}" required
                    class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none"
                    placeholder="Contoh: Wakaf, Hibah/Donasi">
                @error('nama_sumber_dana')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3 justify-end">
                <a href="{{ route('admin.sumber-dana.index') }}" class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
