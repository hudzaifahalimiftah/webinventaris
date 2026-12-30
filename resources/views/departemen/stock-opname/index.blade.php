@extends('layouts.app')
@section('title', 'Stock Opname')
@section('page-title', 'Stock Opname')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Stock Opname / Audit Fisik</h2>
            <p class="text-sm text-slate-500">Verifikasi fisik aset dengan scan barcode/QR</p>
        </div>
        <a href="{{ route('departemen.stock-opname.create') }}"
           class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Mulai Sesi Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($sesi->isEmpty())
            <div class="py-16 text-center">
                <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-slate-500 font-medium">Belum ada sesi stock opname</p>
                <p class="text-slate-400 text-sm mt-1">Mulai sesi baru untuk melakukan audit fisik aset</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($sesi as $item)
                <div class="flex items-center gap-4 px-5 py-4 hover:bg-slate-50/70 transition-colors">
                    <div class="w-10 h-10 {{ $item->status==='berjalan' ? 'bg-teal-100' : 'bg-slate-100' }} rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 {{ $item->status==='berjalan' ? 'text-teal-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-800">{{ $item->nama_sesi }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $item->tanggal_mulai->format('d/m/Y') }}
                            @if($item->tanggal_selesai) – {{ $item->tanggal_selesai->format('d/m/Y') }} @endif
                            · {{ $item->detail_count }} item discan
                        </p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $item->status==='berjalan' ? 'bg-teal-100 text-teal-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $item->status === 'berjalan' ? 'Berjalan' : 'Selesai' }}
                        </span>
                        <a href="{{ $item->status==='berjalan' ? route('departemen.stock-opname.show',$item->id_sesi) : route('departemen.stock-opname.laporan',$item->id_sesi) }}"
                           class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $sesi->links() }}</div>
        @endif
    </div>
</div>
@endsection
