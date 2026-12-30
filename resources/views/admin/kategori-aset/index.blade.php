@extends('layouts.app')
@section('title', 'Kategori Aset')
@section('page-title', 'Kategori Aset')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-800">Kategori Aset</h2>
        <a href="{{ route('admin.kategori-aset.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            + Tambah Kategori
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="divide-y divide-slate-50">
            @forelse($kategori as $kat)
            <div class="flex items-center justify-between px-5 py-3 hover:bg-slate-50/70">
                <div>
                    <p class="font-medium text-slate-800">{{ $kat->nama_kategori }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ $kat->id_entitas ? ($kat->entitas->nama_entitas ?? '-') : 'Umum (semua entitas)' }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.kategori-aset.edit', $kat->id_kategori) }}"
                       class="text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-3 py-1.5 rounded-lg transition-colors">Edit</a>
                    <form method="POST" action="{{ route('admin.kategori-aset.destroy', $kat->id_kategori) }}"
                          onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 border border-red-200 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-8">Belum ada kategori</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
