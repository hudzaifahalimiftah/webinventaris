@extends('layouts.app')
@section('title', 'Laporan & Cetak')
@section('page-title', 'Laporan & Cetak')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Laporan Inventaris</h2>
            <p class="text-sm text-slate-500">{{ $departemen->nama_departemen }} – {{ $departemen->entitas->nama_entitas ?? '' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('departemen.laporan.pdf', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export PDF
            </a>
            <a href="{{ route('departemen.laporan.excel', request()->query()) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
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
            <select name="kategori" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ request('kategori')==$kat->id_kategori?'selected':'' }}>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
            <select name="ruangan" class="text-sm border border-slate-200 rounded-full px-4 py-2 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Ruangan</option>
                @foreach($ruangan as $r)
                    <option value="{{ $r->id_ruangan }}" {{ request('ruangan')==$r->id_ruangan?'selected':'' }}>{{ $r->nama_ruangan }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-primary-600 text-white text-sm px-4 py-2 rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request()->hasAny(['kondisi','status','kategori','ruangan']))
                <a href="{{ route('departemen.laporan.index') }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    {{-- Ringkasan Nilai --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-primary-100">
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Total Aset</p>
            <p class="text-2xl font-bold text-primary-700 mt-1">{{ number_format($aset->count()) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-emerald-100">
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Total Nilai Perolehan</p>
            <p class="text-lg font-bold text-emerald-700 mt-1">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-blue-100">
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Total Nilai Buku</p>
            <p class="text-lg font-bold text-blue-700 mt-1">Rp {{ number_format($totalNilaiBuku, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 ring-amber-100">
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Kondisi Baik</p>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $aset->where('kondisi','baik')->count() }}</p>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 text-sm text-slate-500">
            Menampilkan {{ $aset->count() }} aset
        </div>
        @if($aset->isEmpty())
            <div class="py-12 text-center"><p class="text-slate-400">Tidak ada data aset</p></div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">No</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Kode</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Nama Aset</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden md:table-cell">Kategori</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden lg:table-cell">Ruangan</th>
                        <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Kondisi</th>
                        <th class="text-right text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden sm:table-cell">Harga Perolehan</th>
                        <th class="text-right text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden sm:table-cell">Nilai Buku</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($aset as $i => $item)
                    @php
                        $kondisiColor = ['baik'=>'bg-emerald-100 text-emerald-700','rusak_ringan'=>'bg-amber-100 text-amber-700','rusak_berat'=>'bg-red-100 text-red-700'];
                        $kondisiLabel = ['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat'];
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-4 py-3 text-slate-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $item->kode_aset }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item->nama_aset }}</td>
                        <td class="px-4 py-3 text-slate-600 hidden md:table-cell">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600 hidden lg:table-cell text-xs">{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $kondisiColor[$item->kondisi] ?? '' }}">{{ $kondisiLabel[$item->kondisi] ?? $item->kondisi }}</span>
                        </td>
                        <td class="px-4 py-3 text-right text-slate-600 hidden sm:table-cell text-xs">
                            {{ $item->harga_perolehan ? 'Rp '.number_format($item->harga_perolehan,0,',','.') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-slate-700 hidden sm:table-cell text-xs">
                            {{ $item->nilai_buku !== null ? 'Rp '.number_format($item->nilai_buku,0,',','.') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200">
                    <tr>
                        <td colspan="6" class="px-4 py-3 text-sm font-semibold text-slate-700 text-right hidden sm:table-cell">Total:</td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-slate-800 hidden sm:table-cell">Rp {{ number_format($totalNilai,0,',','.') }}</td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-slate-800 hidden sm:table-cell">Rp {{ number_format($totalNilaiBuku,0,',','.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
