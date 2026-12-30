@extends('layouts.app')
@section('title', 'Perbaikan Aset')
@section('page-title', 'Perbaikan Aset')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Pengajuan Perbaikan</h2>
            <p class="text-sm text-slate-500">Daftar pengajuan perbaikan aset departemen Anda</p>
        </div>
        <a href="{{ route('departemen.perbaikan.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajukan Perbaikan
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['diajukan'=>'Diajukan','diverifikasi'=>'Diverifikasi','ditolak'=>'Ditolak','dalam_perbaikan'=>'Dalam Perbaikan','selesai'=>'Selesai'] as $val=>$label)
                    <option value="{{ $val }}" {{ request('status')==$val?'selected':'' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request('status'))
                <a href="{{ route('departemen.perbaikan.index') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($perbaikan->isEmpty())
            <div class="py-16 text-center">
                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                </div>
                <p class="text-slate-500 font-medium">Belum ada pengajuan perbaikan</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($perbaikan as $item)
                @php
                    $statusColor = ['diajukan'=>'bg-yellow-100 text-yellow-700','diverifikasi'=>'bg-blue-100 text-blue-700','ditolak'=>'bg-red-100 text-red-700','dalam_perbaikan'=>'bg-orange-100 text-orange-700','selesai'=>'bg-emerald-100 text-emerald-700'];
                    $statusLabel = ['diajukan'=>'Diajukan','diverifikasi'=>'Diverifikasi','ditolak'=>'Ditolak','dalam_perbaikan'=>'Dalam Perbaikan','selesai'=>'Selesai'];
                @endphp
                <div class="flex items-center gap-4 px-5 py-4 hover:bg-slate-50/70 transition-colors">
                    <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-800 truncate">{{ $item->aset->nama_aset ?? '-' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ Str::limit($item->deskripsi_kerusakan, 60) }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $item->tanggal_pengajuan->format('d/m/Y') }} · {{ $item->pengaju->nama_lengkap ?? '-' }}</p>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor[$item->status] ?? 'bg-slate-100 text-slate-600' }}">
                            {{ $statusLabel[$item->status] ?? $item->status }}
                        </span>
                        <a href="{{ route('departemen.perbaikan.show', $item->id_pengajuan) }}"
                           class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $perbaikan->links() }}</div>
        @endif
    </div>
</div>
@endsection
