@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Inventaris Pusat')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="text-lg font-semibold text-slate-800">Laporan Inventaris – Seluruh Entitas</h2>
        <div class="flex gap-2">
            <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
                📄 Export PDF
            </a>
            <a href="{{ route('admin.laporan.excel', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
                📊 Export Excel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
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
                <option value="dihapuskan" {{ request('status')=='dihapuskan'?'selected':'' }}>Dihapuskan</option>
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request()->hasAny(['entitas','kondisi','status']))
                <a href="{{ route('admin.laporan.index') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-primary-100">
            <p class="text-xs text-slate-500 font-medium uppercase">Total Aset</p>
            <p class="text-2xl font-bold text-primary-700 mt-1">{{ number_format($aset->count()) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-emerald-100">
            <p class="text-xs text-slate-500 font-medium uppercase">Nilai Perolehan</p>
            <p class="text-base font-bold text-emerald-700 mt-1">Rp {{ number_format($totalNilai,0,',','.') }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-blue-100">
            <p class="text-xs text-slate-500 font-medium uppercase">Nilai Buku</p>
            <p class="text-base font-bold text-blue-700 mt-1">Rp {{ number_format($totalNilaiBuku,0,',','.') }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-red-100">
            <p class="text-xs text-slate-500 font-medium uppercase">Rusak</p>
            <p class="text-2xl font-bold text-red-700 mt-1">{{ $aset->whereIn('kondisi',['rusak_ringan','rusak_berat'])->count() }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 text-sm text-slate-500">{{ $aset->count() }} aset</div>
        @if($aset->isEmpty())
            <div class="py-12 text-center"><p class="text-slate-400">Tidak ada data</p></div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-5 py-3">Kode & Nama</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden md:table-cell">Entitas</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden lg:table-cell">Departemen</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase px-4 py-3">Kondisi</th>
                        <th class="text-right text-xs font-semibold text-slate-500 uppercase px-4 py-3 hidden sm:table-cell">Nilai Buku</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($aset as $item)
                    @php
                        $kondisiColor = ['baik'=>'bg-emerald-100 text-emerald-700','rusak_ringan'=>'bg-amber-100 text-amber-700','rusak_berat'=>'bg-red-100 text-red-700'];
                        $kondisiLabel = ['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat'];
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3">
                            <p class="font-medium text-slate-800">{{ $item->nama_aset }}</p>
                            <p class="text-xs font-mono text-slate-400">{{ $item->kode_aset }}</p>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="text-xs bg-primary-100 text-primary-700 px-2 py-0.5 rounded-full font-medium">{{ $item->departemenPemilik->entitas->kode_entitas ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-600 text-xs hidden lg:table-cell">{{ $item->departemenPemilik->nama_departemen ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $kondisiColor[$item->kondisi] ?? '' }}">{{ $kondisiLabel[$item->kondisi] ?? $item->kondisi }}</span>
                        </td>
                        <td class="px-4 py-3 text-right text-xs text-slate-600 hidden sm:table-cell">
                            {{ $item->nilai_buku !== null ? 'Rp '.number_format($item->nilai_buku,0,',','.') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
