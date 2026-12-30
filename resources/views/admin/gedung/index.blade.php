@extends('layouts.app')
@section('title', 'Gedung & Ruangan')
@section('page-title', 'Gedung & Ruangan')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-800">Gedung & Lantai</h2>
        <a href="{{ route('admin.gedung.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Gedung
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($gedung as $g)
        <div class="bg-white rounded-2xl shadow-card p-5 hover:shadow-soft transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                </div>
                <a href="{{ route('admin.gedung.edit', $g->id_gedung) }}" class="text-xs text-slate-400 hover:text-primary-600">Edit</a>
            </div>
            <h3 class="font-semibold text-slate-800">{{ $g->nama_gedung }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">{{ $g->entitas->kode_entitas ?? '-' }} – {{ $g->entitas->nama_entitas ?? '-' }}</p>
            <p class="text-xs text-slate-400 mt-2">{{ $g->lantai_count }} lantai</p>
            <a href="{{ route('admin.gedung.show', $g->id_gedung) }}"
               class="mt-3 block w-full text-center text-xs font-medium text-primary-600 hover:text-primary-800 border border-primary-200 hover:bg-primary-50 rounded-xl py-2 transition-colors">
                Kelola Lantai & Ruangan →
            </a>
        </div>
        @empty
        <div class="col-span-3 py-16 text-center bg-white rounded-2xl shadow-card">
            <p class="text-slate-400">Belum ada gedung. <a href="{{ route('admin.gedung.create') }}" class="text-primary-600 hover:underline">Tambah sekarang</a></p>
        </div>
        @endforelse
    </div>
</div>
@endsection
