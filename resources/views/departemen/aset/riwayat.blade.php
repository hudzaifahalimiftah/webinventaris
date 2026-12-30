@extends('layouts.app')
@section('title', 'Riwayat Aset')
@section('page-title', 'Riwayat Aset')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center gap-3">
        <a href="{{ route('departemen.aset.show', $aset->id_aset) }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            {{ $aset->nama_aset }}
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-6">
        <h2 class="font-semibold text-slate-800 mb-1">Timeline Riwayat</h2>
        <p class="text-xs text-slate-400 mb-6 font-mono">{{ $aset->kode_aset }}</p>

        @if($riwayat->isEmpty())
            <p class="text-slate-400 text-sm text-center py-8">Belum ada riwayat</p>
        @else
        <div class="relative">
            <div class="absolute left-5 top-2 bottom-2 w-0.5 bg-slate-100"></div>
            <div class="space-y-6">
                @foreach($riwayat as $r)
                @php
                    $icons = ['input'=>['🟢','bg-emerald-100'],'edit'=>['✏️','bg-slate-100'],'perbaikan'=>['🔧','bg-orange-100'],'peminjaman'=>['↔️','bg-blue-100'],'mutasi'=>['🔄','bg-violet-100'],'penghapusan'=>['🗑️','bg-red-100'],'opname'=>['📋','bg-teal-100']];
                    [$icon, $bg] = $icons[$r->jenis_aktivitas] ?? ['📌','bg-slate-100'];
                    $jenisLabel = ['input'=>'Input Aset','edit'=>'Edit Data','perbaikan'=>'Perbaikan','peminjaman'=>'Peminjaman','mutasi'=>'Mutasi','penghapusan'=>'Penghapusan','opname'=>'Stock Opname'];
                @endphp
                <div class="flex items-start gap-4 pl-2">
                    <div class="w-8 h-8 {{ $bg }} rounded-full flex items-center justify-center flex-shrink-0 z-10 text-base">
                        {{ $icon }}
                    </div>
                    <div class="flex-1 min-w-0 pb-1">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-slate-700">{{ $jenisLabel[$r->jenis_aktivitas] ?? $r->jenis_aktivitas }}</p>
                            <p class="text-xs text-slate-400 flex-shrink-0">{{ $r->dibuat_pada->format('d/m/Y H:i') }}</p>
                        </div>
                        <p class="text-sm text-slate-600 mt-0.5">{{ $r->keterangan }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">oleh {{ $r->pengguna->nama_lengkap ?? '-' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
