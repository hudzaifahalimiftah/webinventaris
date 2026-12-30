@extends('layouts.app')
@section('title', $departemen->nama_departemen)
@section('page-title', 'Detail Departemen')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.departemen.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('admin.impersonate.start', $departemen->id_departemen) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 text-sm border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-700 px-4 py-2.5 rounded-xl transition-colors">
                    👁 Lihat sebagai Departemen ini
                </button>
            </form>
            <a href="{{ route('admin.departemen.edit', $departemen->id_departemen) }}"
               class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
                Edit
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="font-mono text-sm bg-primary-100 text-primary-700 px-2.5 py-1 rounded-lg font-semibold">{{ $departemen->kode_departemen }}</span>
                    @if($departemen->status_aktif)
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Aktif</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Non-aktif</span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-slate-800">{{ $departemen->nama_departemen }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">{{ $departemen->entitas->nama_entitas ?? '-' }}</p>
            </div>
        </div>

        {{-- Akun Pengguna --}}
        <div class="mb-6">
            <p class="text-sm font-semibold text-slate-700 mb-3">Akun Login ({{ $departemen->pengguna->count() }})</p>
            <div class="space-y-2">
                @forelse($departemen->pengguna as $user)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                            <span class="text-primary-700 text-sm font-semibold">{{ strtoupper(substr($user->nama_lengkap,0,1)) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $user->nama_lengkap }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs {{ $user->status_aktif ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $user->status_aktif ? 'Aktif' : 'Non-aktif' }}
                        </span>
                        <a href="{{ route('admin.pengguna.edit', $user->id_pengguna) }}"
                           class="text-xs text-primary-600 hover:underline">Edit</a>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-400 text-center py-4">Tidak ada akun pengguna</p>
                @endforelse
            </div>
        </div>

        {{-- Ruangan --}}
        @if($departemen->ruangan->count() > 0)
        <div>
            <p class="text-sm font-semibold text-slate-700 mb-3">Ruangan yang Dikelola ({{ $departemen->ruangan->count() }})</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach($departemen->ruangan as $r)
                <div class="p-3 border border-slate-100 rounded-xl text-sm">
                    <p class="font-medium text-slate-700">{{ $r->nama_ruangan }}</p>
                    @if($r->lantai)
                        <p class="text-xs text-slate-400 mt-0.5">{{ $r->lantai->nama_lantai }} – {{ $r->lantai->gedung->nama_gedung ?? '' }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
