@extends('layouts.app')
@section('title', $pengguna->nama_lengkap)
@section('page-title', 'Detail Pengguna')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.pengguna.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <a href="{{ route('admin.pengguna.edit', $pengguna->id_pengguna) }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            Edit
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                <span class="text-primary-700 text-2xl font-bold">{{ strtoupper(substr($pengguna->nama_lengkap,0,1)) }}</span>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-800">{{ $pengguna->nama_lengkap }}</h2>
                <p class="text-sm text-slate-500 font-mono">{{ $pengguna->username }}</p>
                @if($pengguna->email)
                    <p class="text-xs text-slate-400">{{ $pengguna->email }}</p>
                @else
                    <p class="text-xs text-amber-500">Email belum diisi</p>
                @endif
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pengguna->peran === 'admin_support' ? 'bg-primary-100 text-primary-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $pengguna->peran === 'admin_support' ? 'Admin Support' : 'Admin Departemen' }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pengguna->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                        {{ $pengguna->status_aktif ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            @if($pengguna->departemen)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Departemen</p>
                <p class="text-slate-700 mt-0.5">{{ $pengguna->departemen->nama_departemen }}</p>
                <p class="text-xs text-slate-400">{{ $pengguna->departemen->entitas->nama_entitas ?? '' }}</p>
            </div>
            @endif
            @if($pengguna->nomor_telepon)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">No. Telepon</p>
                <p class="text-slate-700 mt-0.5">{{ $pengguna->nomor_telepon }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Terakhir Login</p>
                <p class="text-slate-700 mt-0.5">{{ $pengguna->terakhir_login ? $pengguna->terakhir_login->format('d/m/Y H:i') : 'Belum pernah' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Dibuat</p>
                <p class="text-slate-700 mt-0.5">{{ $pengguna->dibuat_pada->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
