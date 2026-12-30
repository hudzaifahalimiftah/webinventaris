@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Semua Notifikasi</h2>
            <p class="text-sm text-slate-500">Klik notifikasi untuk membuka halaman terkait</p>
        </div>
        <form method="POST" action="{{ route('departemen.notifikasi.baca-semua') }}">
            @csrf
            <button type="submit" class="text-sm text-primary-600 hover:text-primary-800 transition-colors font-medium">
                Tandai semua dibaca
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($notifikasi->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <p class="font-medium text-slate-700 mb-1">Tidak ada notifikasi</p>
                <p class="text-sm text-slate-400">Semua pengajuan dan aktivitas akan muncul di sini</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($notifikasi as $item)
                @php
                    $jenisColor = [
                        'perbaikan'  => 'bg-orange-100 text-orange-600',
                        'peminjaman' => 'bg-blue-100 text-blue-600',
                        'mutasi'     => 'bg-violet-100 text-violet-600',
                        'maintenance'=> 'bg-amber-100 text-amber-600',
                        'penghapusan'=> 'bg-red-100 text-red-600',
                        'opname'     => 'bg-teal-100 text-teal-600',
                    ];
                    $jenisIcon = [
                        'perbaikan'  => '🔧',
                        'peminjaman' => '↔️',
                        'mutasi'     => '🔄',
                        'maintenance'=> '⏰',
                        'penghapusan'=> '🗑️',
                        'opname'     => '📋',
                    ];
                @endphp
                {{-- Wrap seluruh baris dengan link ke route buka --}}
                <a href="{{ route('departemen.notifikasi.buka', $item->id_notifikasi) }}"
                   class="flex items-start gap-4 px-5 py-4 transition-colors
                          {{ !$item->sudah_dibaca ? 'bg-primary-50/40 hover:bg-primary-50/70' : 'hover:bg-slate-50/70' }}">
                    <div class="w-9 h-9 {{ $jenisColor[$item->jenis] ?? 'bg-slate-100 text-slate-500' }} rounded-xl flex items-center justify-center flex-shrink-0 text-base">
                        {{ $jenisIcon[$item->jenis] ?? '🔔' }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-sm text-slate-800 {{ !$item->sudah_dibaca ? 'font-semibold' : 'font-medium' }}">
                                {{ $item->judul }}
                            </p>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                @if(!$item->sudah_dibaca)
                                    <span class="w-2 h-2 bg-primary-500 rounded-full"></span>
                                @endif
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 mt-0.5 line-clamp-2">{{ $item->pesan }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $item->dibuat_pada->diffForHumans() }}</p>
                        @if($item->tautan_terkait)
                            <span class="text-xs text-primary-600 mt-1 inline-flex items-center gap-1">
                                Lihat detail
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $notifikasi->links() }}</div>
        @endif
    </div>
</div>
@endsection
