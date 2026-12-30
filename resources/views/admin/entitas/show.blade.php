@extends('layouts.app')
@section('title', $entitas->nama_entitas)
@section('page-title', 'Detail Lembaga')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.entitas.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <a href="{{ route('admin.entitas.edit', $entitas->id_entitas) }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            Edit Lembaga
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-sm bg-primary-100 text-primary-700 px-2.5 py-1 rounded-lg font-semibold">{{ $entitas->kode_entitas }}</span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">{{ ucfirst($entitas->jenis_entitas) }}</span>
                    @if(!$entitas->status_aktif)
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Non-aktif</span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-slate-800 mt-2">{{ $entitas->nama_entitas }}</h2>
                @if($entitas->induk_direktorat)
                    <p class="text-sm text-slate-500 mt-0.5">{{ $entitas->induk_direktorat }}</p>
                @endif
            </div>
        </div>

        @if($entitas->alamat)
        <div class="bg-slate-50 rounded-xl p-3 mb-5">
            <p class="text-xs text-slate-400 font-medium uppercase tracking-wide mb-1">Alamat</p>
            <p class="text-sm text-slate-700">{{ $entitas->alamat }}</p>
        </div>
        @endif

        <p class="text-sm font-semibold text-slate-700 mb-3">Departemen ({{ $entitas->departemen->count() }})</p>
        <div class="space-y-2">
            @forelse($entitas->departemen as $dept)
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl hover:bg-primary-50/50 transition-colors">
                <div class="flex items-center gap-3">
                    <span class="font-mono text-xs bg-white border border-slate-200 px-2 py-0.5 rounded-lg text-slate-600">{{ $dept->kode_departemen }}</span>
                    <span class="text-sm font-medium text-slate-700">{{ $dept->nama_departemen }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-400">{{ $dept->pengguna->count() }} user</span>
                    <form method="POST" action="{{ route('admin.impersonate.start', $dept->id_departemen) }}">
                        @csrf
                        <button type="submit" class="text-xs text-primary-600 hover:text-primary-800 border border-primary-200 hover:bg-primary-50 px-2.5 py-1 rounded-lg transition-colors">
                            👁 Lihat
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-400 text-center py-4">Belum ada departemen</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
