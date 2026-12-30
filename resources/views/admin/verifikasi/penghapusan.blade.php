@extends('layouts.app')
@section('title', 'Verifikasi Penghapusan')
@section('page-title', 'Verifikasi Penghapusan Aset')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['diajukan'=>'Diajukan','disetujui'=>'Disetujui','ditolak'=>'Ditolak'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($penghapusan->isEmpty())
            <div class="py-16 text-center"><p class="text-slate-500 font-medium">Tidak ada pengajuan penghapusan</p></div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($penghapusan as $item)
                @php
                    $statusColor = ['diajukan'=>'bg-yellow-100 text-yellow-700','disetujui'=>'bg-emerald-100 text-emerald-700','ditolak'=>'bg-red-100 text-red-700'];
                    $statusLabel = ['diajukan'=>'Menunggu','disetujui'=>'Disetujui','ditolak'=>'Ditolak'];
                @endphp
                <div class="px-5 py-4" x-data="{ openAction: false }">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-medium text-slate-800">{{ $item->aset->nama_aset ?? '-' }}</p>
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColor[$item->status] ?? '' }}">{{ $statusLabel[$item->status] ?? $item->status }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $item->aset->departemenPemilik->nama_departemen ?? '-' }} – {{ $item->aset->departemenPemilik->entitas->nama_entitas ?? '-' }}</p>
                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $item->alasan_penghapusan }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $item->tanggal_pengajuan->format('d/m/Y H:i') }} · {{ $item->pengaju->nama_lengkap ?? '-' }}</p>
                        </div>
                        @if($item->status === 'diajukan')
                        <button @click="openAction = !openAction"
                            class="flex-shrink-0 px-4 py-2 bg-primary-50 hover:bg-primary-100 text-primary-700 text-sm font-medium rounded-xl transition-colors">
                            Tindak Lanjut
                        </button>
                        @endif
                    </div>

                    <div x-show="openAction" x-transition class="mt-4 p-4 bg-slate-50 rounded-xl">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <form method="POST" action="{{ route('admin.verifikasi.penghapusan.setujui', $item->id_penghapusan) }}">
                                @csrf
                                <button type="submit"
                                    onclick="return confirm('Setujui penghapusan? Aset akan berstatus DIHAPUSKAN.')"
                                    class="w-full py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl transition-colors">
                                    ✓ Setujui Penghapusan
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.verifikasi.penghapusan.tolak', $item->id_penghapusan) }}" class="space-y-2">
                                @csrf
                                <input type="text" name="catatan" placeholder="Alasan penolakan (wajib)" required
                                    class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-300 outline-none">
                                <button type="submit" class="w-full py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl transition-colors">
                                    ✗ Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $penghapusan->links() }}</div>
        @endif
    </div>
</div>
@endsection
