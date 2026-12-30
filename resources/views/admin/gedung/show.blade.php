@extends('layouts.app')
@section('title', $gedung->nama_gedung)
@section('page-title', 'Kelola Gedung')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.gedung.index') }}" class="text-sm text-slate-500 hover:text-slate-700">← Kembali</a>
            <div>
                <h2 class="text-lg font-semibold text-slate-800">{{ $gedung->nama_gedung }}</h2>
                <p class="text-sm text-slate-500">{{ $gedung->entitas->nama_entitas ?? '-' }}</p>
            </div>
        </div>
        <a href="{{ route('admin.gedung.lantai.create', $gedung->id_gedung) }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            + Tambah Lantai
        </a>
    </div>

    @forelse($gedung->lantai as $lantai)
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center text-sm font-bold text-primary-700">{{ $lantai->urutan }}</span>
                <h3 class="font-semibold text-slate-700">{{ $lantai->nama_lantai }}</h3>
                <span class="text-xs text-slate-400">{{ $lantai->ruangan->count() }} ruangan</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.lantai.ruangan.create', $lantai->id_lantai) }}"
                   class="text-xs text-primary-600 border border-primary-200 hover:bg-primary-50 px-3 py-1.5 rounded-lg transition-colors">+ Ruangan</a>
                <a href="{{ route('admin.lantai.edit', $lantai->id_lantai) }}"
                   class="text-xs text-slate-500 border border-slate-200 hover:bg-slate-50 px-3 py-1.5 rounded-lg transition-colors">Edit</a>
            </div>
        </div>
        @if($lantai->ruangan->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 p-4">
            @foreach($lantai->ruangan as $ruangan)
            <div class="border border-slate-100 rounded-xl p-3 hover:border-primary-200 transition-colors">
                <p class="text-sm font-medium text-slate-700 truncate">{{ $ruangan->nama_ruangan }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ $ruangan->departemen->nama_departemen ?? '-' }}</p>
                <a href="{{ route('admin.ruangan.edit', $ruangan->id_ruangan) }}" class="text-xs text-primary-600 hover:underline mt-1 inline-block">Edit</a>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-sm text-slate-400 px-5 py-3">Belum ada ruangan. <a href="{{ route('admin.lantai.ruangan.create', $lantai->id_lantai) }}" class="text-primary-600 hover:underline">Tambah ruangan</a></p>
        @endif
    </div>
    @empty
    <div class="bg-white rounded-2xl shadow-card py-16 text-center">
        <p class="text-slate-400">Belum ada lantai. <a href="{{ route('admin.gedung.lantai.create', $gedung->id_gedung) }}" class="text-primary-600 hover:underline">Tambah lantai pertama</a></p>
    </div>
    @endforelse
</div>
@endsection
