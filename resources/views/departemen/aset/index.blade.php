@extends('layouts.app')
@section('title', 'Inventaris Aset')
@section('page-title', 'Inventaris Aset')

@section('content')
<div class="space-y-5" x-data="{ showFilter: false }">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Daftar Aset</h2>
            <p class="text-sm text-slate-500">{{ $departemen->nama_departemen }} – {{ $departemen->entitas->nama_entitas ?? '' }}</p>
        </div>
        <a href="{{ route('departemen.aset.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Aset
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" action="{{ route('departemen.aset.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Search --}}
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                    </svg>
                    <input type="text" name="cari" value="{{ request('cari') }}"
                        placeholder="Cari nama, kode, merk, nomor seri..."
                        class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 focus:border-primary-400 outline-none">
                </div>
                {{-- Filter Pills --}}
                <select name="kondisi"
                    class="text-sm border border-slate-200 rounded-full px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi')=='baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ request('kondisi')=='rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ request('kondisi')=='rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
                <select name="status"
                    class="text-sm border border-slate-200 rounded-full px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status')=='tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ request('status')=='dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dalam_perbaikan" {{ request('status')=='dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="dihapuskan" {{ request('status')=='dihapuskan' ? 'selected' : '' }}>Dihapuskan</option>
                </select>
                <select name="kategori"
                    class="text-sm border border-slate-200 rounded-full px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori')==$kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                    class="bg-primary-600 text-white text-sm px-5 py-2.5 rounded-xl hover:bg-primary-700 transition-colors">
                    Filter
                </button>
                @if(request()->hasAny(['cari','kondisi','status','kategori']))
                    <a href="{{ route('departemen.aset.index') }}"
                       class="text-sm text-slate-500 hover:text-slate-700 px-3 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($aset->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <p class="text-slate-500 font-medium">Belum ada aset</p>
                <p class="text-slate-400 text-sm mt-1">Mulai tambah aset baru untuk departemen ini.</p>
                <a href="{{ route('departemen.aset.create') }}" class="inline-block mt-4 bg-primary-600 text-white text-sm px-5 py-2.5 rounded-xl hover:bg-primary-700 transition-colors">
                    + Tambah Aset
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-5 py-3">Aset</th>
                            <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden md:table-cell">Kategori</th>
                            <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden lg:table-cell">Lokasi</th>
                            <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3">Kondisi</th>
                            <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wide px-4 py-3 hidden sm:table-cell">Status</th>
                            <th class="px-4 py-3 w-20"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($aset as $item)
                        @php
                            $kondisiColor = ['baik'=>'bg-emerald-100 text-emerald-700', 'rusak_ringan'=>'bg-amber-100 text-amber-700', 'rusak_berat'=>'bg-red-100 text-red-700'];
                            $statusColor  = ['tersedia'=>'bg-blue-100 text-blue-700', 'dipinjam'=>'bg-orange-100 text-orange-700', 'dalam_perbaikan'=>'bg-purple-100 text-purple-700', 'dihapuskan'=>'bg-slate-100 text-slate-500'];
                            $kondisiLabel = ['baik'=>'Baik', 'rusak_ringan'=>'Rusak Ringan', 'rusak_berat'=>'Rusak Berat'];
                            $statusLabel  = ['tersedia'=>'Tersedia', 'dipinjam'=>'Dipinjam', 'dalam_perbaikan'=>'Dalam Perbaikan', 'dihapuskan'=>'Dihapuskan'];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($item->foto->first())
                                        <img src="{{ Storage::url($item->foto->first()->url_foto) }}"
                                             class="w-10 h-10 rounded-xl object-cover flex-shrink-0" alt="">
                                    @else
                                        <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-slate-800">{{ $item->nama_aset }}</p>
                                        <p class="text-xs text-slate-400 font-mono">{{ $item->kode_aset }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 hidden md:table-cell">
                                <span class="text-slate-600">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-4 hidden lg:table-cell">
                                <span class="text-slate-600 text-xs">
                                    {{ $item->ruangan->nama_ruangan ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $kondisiColor[$item->kondisi] ?? '' }}">
                                    {{ $kondisiLabel[$item->kondisi] ?? $item->kondisi }}
                                </span>
                            </td>
                            <td class="px-4 py-4 hidden sm:table-cell">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor[$item->status] ?? '' }}">
                                    {{ $statusLabel[$item->status] ?? $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <a href="{{ route('departemen.aset.show', $item->id_aset) }}"
                                   class="w-8 h-8 bg-primary-100 hover:bg-primary-200 rounded-full flex items-center justify-center transition-colors ml-auto">
                                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $aset->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
