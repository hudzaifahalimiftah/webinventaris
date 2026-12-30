@extends('layouts.app')
@section('title', 'Verifikasi Perbaikan')
@section('page-title', 'Verifikasi Pengajuan Perbaikan')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['diajukan'=>'Diajukan','diverifikasi'=>'Diverifikasi','ditolak'=>'Ditolak','dalam_perbaikan'=>'Dalam Perbaikan','selesai'=>'Selesai'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <select name="entitas" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Lembaga</option>
                @foreach($entitas as $e)
                    <option value="{{ $e->id_entitas }}" {{ request('entitas')==$e->id_entitas?'selected':'' }}>{{ $e->nama_entitas }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request()->hasAny(['status','entitas']))
                <a href="{{ route('admin.verifikasi.perbaikan') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($perbaikan->isEmpty())
            <div class="py-16 text-center">
                <p class="text-slate-500 font-medium">Tidak ada pengajuan perbaikan</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($perbaikan as $item)
                @php
                    $statusColor = ['diajukan'=>'bg-yellow-100 text-yellow-700','diverifikasi'=>'bg-blue-100 text-blue-700','ditolak'=>'bg-red-100 text-red-700','dalam_perbaikan'=>'bg-orange-100 text-orange-700','selesai'=>'bg-emerald-100 text-emerald-700'];
                    $statusLabel = ['diajukan'=>'Diajukan','diverifikasi'=>'Diverifikasi','ditolak'=>'Ditolak','dalam_perbaikan'=>'Dalam Perbaikan','selesai'=>'Selesai'];
                @endphp
                <div class="px-5 py-4" x-data="{ openAction: false }">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-medium text-slate-800">{{ $item->aset->nama_aset ?? '-' }}</p>
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColor[$item->status] ?? '' }}">{{ $statusLabel[$item->status] ?? $item->status }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $item->departemenPengaju->nama_departemen ?? '-' }} –
                                {{ $item->departemenPengaju->entitas->nama_entitas ?? '-' }}
                            </p>
                            <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $item->deskripsi_kerusakan }}</p>
                            <div class="flex items-center gap-4 mt-1.5">
                                <p class="text-xs text-slate-400">{{ $item->tanggal_pengajuan->format('d/m/Y H:i') }}</p>
                                @if($item->estimasi_biaya)
                                    <p class="text-xs text-slate-500">Est: Rp {{ number_format($item->estimasi_biaya,0,',','.') }}</p>
                                @endif
                            </div>
                        </div>
                        @if($item->status === 'diajukan')
                        <button @click="openAction = !openAction"
                            class="flex-shrink-0 px-4 py-2 bg-primary-50 hover:bg-primary-100 text-primary-700 text-sm font-medium rounded-xl transition-colors">
                            Tindak Lanjut
                        </button>
                        @elseif($item->status === 'diverifikasi')
                        <button @click="openAction = !openAction"
                            class="flex-shrink-0 px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-medium rounded-xl transition-colors">
                            Tandai Selesai
                        </button>
                        @endif
                    </div>

                    {{-- Panel Aksi --}}
                    <div x-show="openAction" x-transition class="mt-4 p-4 bg-slate-50 rounded-xl space-y-3">
                        @if($item->status === 'diajukan')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <form method="POST" action="{{ route('admin.verifikasi.perbaikan.setujui', $item->id_pengajuan) }}" class="space-y-2">
                                @csrf
                                <textarea name="catatan" rows="2" placeholder="Catatan (opsional)..."
                                    class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none"></textarea>
                                <button type="submit" class="w-full py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl transition-colors">
                                    ✓ Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.verifikasi.perbaikan.tolak', $item->id_pengajuan) }}" class="space-y-2">
                                @csrf
                                <textarea name="catatan" rows="2" placeholder="Alasan penolakan (wajib)..." required
                                    class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-300 outline-none resize-none"></textarea>
                                <button type="submit" class="w-full py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl transition-colors">
                                    ✗ Tolak
                                </button>
                            </form>
                        </div>
                        @elseif($item->status === 'diverifikasi')
                        <form method="POST" action="{{ route('admin.verifikasi.perbaikan.selesai', $item->id_pengajuan) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @csrf
                            <input type="text" name="vendor_teknisi" placeholder="Vendor / Teknisi"
                                class="px-3 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                            <input type="number" name="biaya_aktual" placeholder="Biaya Aktual (Rp)" min="0"
                                class="px-3 py-2 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
                            <button type="submit" class="py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl transition-colors">
                                ✓ Selesai
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-5 py-4 border-t border-slate-100">{{ $perbaikan->links() }}</div>
        @endif
    </div>
</div>
@endsection
