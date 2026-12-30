@extends('layouts.app')
@section('title', 'Peminjaman Aset')
@section('page-title', 'Peminjaman Aset')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Peminjaman Aset</h2>
            <p class="text-sm text-slate-500">Cari aset yang tersedia dari departemen lain, atau kelola permintaan masuk</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 bg-slate-100 p-1 rounded-2xl w-full sm:w-auto sm:inline-flex">
        @php
            $tabs = [
                'cari'  => ['label' => 'Cari Aset',        'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                'saya'  => ['label' => 'Peminjaman Saya',   'icon' => 'M7 16l-4-4m0 0l4-4m-4 4h14'],
                'masuk' => ['label' => 'Permintaan Masuk',  'icon' => 'M17 16l4-4m0 0l-4-4m4 4H7'],
            ];
        @endphp
        @foreach($tabs as $key => $tabData)
        <a href="{{ route('departemen.peminjaman.index', ['tab' => $key]) }}"
           class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all
                  {{ $tab === $key ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tabData['icon'] }}"/>
            </svg>
            {{ $tabData['label'] }}
            @if($key === 'masuk' && $jumlahPermintaanPending > 0)
                <span class="ml-1 min-w-[1.25rem] h-5 px-1 bg-red-500 text-white text-xs font-semibold rounded-full flex items-center justify-center">
                    {{ $jumlahPermintaanPending }}
                </span>
            @endif
        </a>
        @endforeach
    </div>

    {{-- ============================================================ --}}
    {{-- TAB: Cari Aset                                               --}}
    {{-- ============================================================ --}}
    @if($tab === 'cari')
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" action="{{ route('departemen.peminjaman.index') }}" class="flex flex-wrap gap-3">
            <input type="hidden" name="tab" value="cari">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari nama aset..."
                    class="w-full text-sm border border-slate-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none">
            </div>
            <select name="id_kategori" class="text-sm border border-slate-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <select name="id_departemen_pemilik" class="text-sm border border-slate-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Departemen</option>
                @foreach($daftarDept as $dept)
                    <option value="{{ $dept->id_departemen }}" {{ request('id_departemen_pemilik') == $dept->id_departemen ? 'selected' : '' }}>
                        {{ $dept->nama_departemen }} – {{ $dept->entitas->nama_entitas ?? '' }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                Cari
            </button>
            @if(request()->hasAny(['q','id_kategori','id_departemen_pemilik']))
                <a href="{{ route('departemen.peminjaman.index', ['tab' => 'cari']) }}"
                   class="px-4 py-2.5 text-sm text-slate-500 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    @if($asetTersedia->isEmpty())
        <div class="bg-white rounded-2xl shadow-card py-16 text-center">
            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <p class="font-medium text-slate-700 mb-1">Tidak ada aset yang ditemukan</p>
            <p class="text-sm text-slate-400">
                @if(request()->hasAny(['q','id_kategori','id_departemen_pemilik']))
                    Coba ubah filter pencarian atau
                    <a href="{{ route('departemen.peminjaman.index', ['tab' => 'cari']) }}" class="text-primary-600 hover:underline">reset filter</a>
                @else
                    Belum ada aset tersedia dari departemen lain saat ini
                @endif
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($asetTersedia as $aset)
            <div class="bg-white rounded-2xl shadow-card p-5 flex flex-col gap-3 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-800 truncate">{{ $aset->nama_aset }}</p>
                        <p class="text-xs font-mono text-primary-600 mt-0.5">{{ $aset->kode_aset }}</p>
                    </div>
                    <span class="flex-shrink-0 px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full">
                        Tersedia
                    </span>
                </div>

                <div class="space-y-1.5 text-sm">
                    <div class="flex items-center gap-2 text-slate-600">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span>{{ $aset->kategori->nama_kategori ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-slate-600">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="truncate">{{ $aset->departemenPemilik->nama_departemen ?? '-' }}</span>
                    </div>
                    @if($aset->departemenPemilik?->entitas)
                    <div class="flex items-center gap-2 text-slate-500">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                        </svg>
                        <span class="text-xs truncate">{{ $aset->departemenPemilik->entitas->nama_entitas }}</span>
                    </div>
                    @endif
                    <div class="flex items-center gap-2 text-slate-600">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Kondisi: <span class="font-medium {{ $aset->kondisi === 'baik' ? 'text-emerald-700' : 'text-amber-700' }}">{{ ucfirst($aset->kondisi) }}</span></span>
                    </div>
                </div>

                <div class="pt-1 mt-auto">
                    <a href="{{ route('departemen.peminjaman.create', ['id_aset' => $aset->id_aset]) }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h14"/>
                        </svg>
                        Ajukan Peminjaman
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl shadow-card px-5 py-4">
            {{ $asetTersedia->links() }}
        </div>
    @endif
    @endif

    {{-- ============================================================ --}}
    {{-- TAB: Peminjaman Saya                                         --}}
    {{-- ============================================================ --}}
    @if($tab === 'saya')
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" action="{{ route('departemen.peminjaman.index') }}" class="flex flex-wrap gap-3">
            <input type="hidden" name="tab" value="saya">
            <select name="status" class="text-sm border border-slate-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['diajukan'=>'Diajukan','dipinjam'=>'Dipinjam','dikembalikan'=>'Dikembalikan','ditolak'=>'Ditolak'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request('status'))
                <a href="{{ route('departemen.peminjaman.index', ['tab' => 'saya']) }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($peminjamanSaya->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16l-4-4m0 0l4-4m-4 4h14"/>
                    </svg>
                </div>
                <p class="font-medium text-slate-700 mb-1">Belum ada peminjaman</p>
                <p class="text-sm text-slate-400 mb-4">Anda belum pernah mengajukan peminjaman aset</p>
                <a href="{{ route('departemen.peminjaman.index', ['tab' => 'cari']) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Cari Aset untuk Dipinjam
                </a>
            </div>
        @else
            @include('departemen.peminjaman._tabel_list', ['items' => $peminjamanSaya, 'perspektif' => 'peminjam', 'idDept' => $idDept])
            <div class="px-5 py-4 border-t border-slate-100">{{ $peminjamanSaya->links() }}</div>
        @endif
    </div>
    @endif

    {{-- ============================================================ --}}
    {{-- TAB: Permintaan Masuk                                        --}}
    {{-- ============================================================ --}}
    @if($tab === 'masuk')
    <div class="bg-white rounded-2xl shadow-card p-4">
        <form method="GET" action="{{ route('departemen.peminjaman.index') }}" class="flex flex-wrap gap-3">
            <input type="hidden" name="tab" value="masuk">
            <select name="status" class="text-sm border border-slate-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['diajukan'=>'Diajukan','dipinjam'=>'Dipinjam','dikembalikan'=>'Dikembalikan','ditolak'=>'Ditolak'] as $v=>$l)
                    <option value="{{ $v }}" {{ request('status')==$v?'selected':'' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700 transition-colors">Filter</button>
            @if(request('status'))
                <a href="{{ route('departemen.peminjaman.index', ['tab' => 'masuk']) }}" class="text-sm text-slate-500 px-3 py-2 border border-slate-200 rounded-xl hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        @if($permintaanMasuk->isEmpty())
            <div class="py-16 text-center">
                <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7"/>
                    </svg>
                </div>
                <p class="font-medium text-slate-700 mb-1">Tidak ada permintaan masuk</p>
                <p class="text-sm text-slate-400">Belum ada departemen lain yang meminjam aset Anda</p>
            </div>
        @else
            @include('departemen.peminjaman._tabel_list', ['items' => $permintaanMasuk, 'perspektif' => 'pemilik', 'idDept' => $idDept])
            <div class="px-5 py-4 border-t border-slate-100">{{ $permintaanMasuk->links() }}</div>
        @endif
    </div>
    @endif

</div>
@endsection
