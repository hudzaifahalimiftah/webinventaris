@extends('layouts.app')
@section('title', 'Penghapusan Aset')
@section('page-title', 'Penghapusan Aset (Write-off)')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Penghapusan Aset</h2>
            <p class="text-sm text-slate-500">Pengajuan write-off aset rusak berat atau hilang</p>
        </div>
        <a href="{{ route('departemen.penghapusan.create') }}"
           class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajukan Penghapusan
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['diajukan'=>'Diajukan','disetujui'=>'Disetujui','ditolak'=>'Ditolak'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request('status'))
                <a href="{{ route('departemen.penghapusan.index') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($penghapusan->isEmpty())
            <div class="py-16 text-center">
                <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <p class="text-slate-500 font-medium">Belum ada pengajuan penghapusan</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($penghapusan as $item)
                @php
                    $statusColor = ['diajukan'=>'bg-yellow-100 text-yellow-700','disetujui'=>'bg-emerald-100 text-emerald-700','ditolak'=>'bg-red-100 text-red-700'];
                    $statusLabel = ['diajukan'=>'Menunggu','disetujui'=>'Disetujui','ditolak'=>'Ditolak'];
                @endphp
                <div class="flex items-center gap-4 px-5 py-4 hover:bg-slate-50/70 transition-colors">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-800 truncate">{{ $item->aset->nama_aset ?? '-' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ Str::limit($item->alasan_penghapusan, 60) }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $item->tanggal_pengajuan->format('d/m/Y') }} · {{ $item->nomor_berita_acara }}</p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor[$item->status] ?? '' }}">
                            {{ $statusLabel[$item->status] ?? $item->status }}
                        </span>
                        <a href="{{ route('departemen.penghapusan.show', $item->id_penghapusan) }}"
                           class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $penghapusan->links() }}</div>
        @endif
    </div>
</div>
@endsection
