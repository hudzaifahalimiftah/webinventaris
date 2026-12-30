@extends('layouts.app')
@section('title', $lantai->nama_lantai)
@section('page-title', 'Ruangan')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.gedung.show', $lantai->id_gedung) }}" class="text-sm text-slate-500 hover:text-slate-700">← {{ $lantai->gedung->nama_gedung }}</a>
            <h2 class="text-lg font-semibold text-slate-800">{{ $lantai->nama_lantai }}</h2>
        </div>
        <a href="{{ route('admin.lantai.ruangan.create', $lantai->id_lantai) }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            + Tambah Ruangan
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @forelse($lantai->ruangan as $ruangan)
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-50 last:border-0">
            <div>
                <p class="font-medium text-slate-800">{{ $ruangan->nama_ruangan }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $ruangan->departemen->nama_departemen ?? '-' }}</p>
            </div>
            <a href="{{ route('admin.ruangan.edit', $ruangan->id_ruangan) }}"
               class="text-sm text-primary-600 hover:underline">Edit</a>
        </div>
        @empty
        <p class="text-slate-400 text-sm text-center py-8">Belum ada ruangan</p>
        @endforelse
    </div>
</div>
@endsection
