@extends('layouts.app')
@section('title', 'Semua Aset')
@section('page-title', 'Semua Aset (Lintas Entitas)')

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="flex-1 relative min-w-48">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, kode, merk..."
                    class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
            <select name="entitas" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Lembaga</option>
                @foreach($entitas as $e)
                    <option value="{{ $e->id_entitas }}" {{ request('entitas')==$e->id_entitas?'selected':'' }}>{{ $e->kode_entitas }} – {{ $e->nama_entitas }}</option>
                @endforeach
            </select>
            <select name="kondisi" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Kondisi</option>
                <option value="baik" {{ request('kondisi')=='baik'?'selected':'' }}>Baik</option>
                <option value="rusak_ringan" {{ request('kondisi')=='rusak_ringan'?'selected':'' }}>Rusak Ringan</option>
                <option value="rusak_berat" {{ request('kondisi')=='rusak_berat'?'selected':'' }}>Rusak Berat</option>
            </select>
            <select name="status" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ request('status')=='tersedia'?'selected':'' }}>Tersedia</option>
                <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                <option value="dalam_perbaikan" {{ request('status')=='dalam_perbaikan'?'selected':'' }}>Dalam Perbaikan</option>
                <option value="dihapuskan" {{ request('status')=='dihapuskan'?'selected':'' }}>Dihapuskan</option>
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request()->hasAny(['cari','entitas','kondisi','status','kategori']))
                <a href="{{ route('admin.aset.index') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 text-sm text-slate-500">
            {{ $aset->total() }} aset ditemukan
        </div>
        @if($aset->isEmpty())
            <div class="py-16 text-center"><p class="text-slate-400">Tidak ada aset</p></div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-5 py-3">Aset</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden md:table-cell">Departemen</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden lg:table-cell">Entitas</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3">Kondisi</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden sm:table-cell">Status</th>
                        <th class="px-4 py-3 w-16"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($aset as $item)
                    @php
                        $kondisiColor = ['baik'=>'bg-emerald-100 text-emerald-700','rusak_ringan'=>'bg-amber-100 text-amber-700','rusak_berat'=>'bg-red-100 text-red-700'];
                        $statusColor  = ['tersedia'=>'bg-blue-100 text-blue-700','dipinjam'=>'bg-orange-100 text-orange-700','dalam_perbaikan'=>'bg-purple-100 text-purple-700','dihapuskan'=>'bg-slate-100 text-slate-500'];
                        $kondisiLabel = ['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat'];
                        $statusLabel  = ['tersedia'=>'Tersedia','dipinjam'=>'Dipinjam','dalam_perbaikan'=>'Dalam Perbaikan','dihapuskan'=>'Dihapuskan'];
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-3">
                            <p class="font-medium text-slate-800">{{ $item->nama_aset }}</p>
                            <p class="text-xs font-mono text-slate-400">{{ $item->kode_aset }}</p>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-slate-600 text-xs">{{ $item->departemenPemilik->nama_departemen ?? '-' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell text-xs">
                            <span class="bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full font-medium">{{ $item->departemenPemilik->entitas->kode_entitas ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $kondisiColor[$item->kondisi] ?? '' }}">{{ $kondisiLabel[$item->kondisi] ?? $item->kondisi }}</span>
                        </td>
                        <td class="px-4 py-3 hidden sm:table-cell">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor[$item->status] ?? '' }}">{{ $statusLabel[$item->status] ?? $item->status }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.aset.show', $item->id_aset) }}"
                               class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center justify-center transition-colors ml-auto">
                                <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100">{{ $aset->links() }}</div>
        @endif
    </div>
</div>
@endsection
