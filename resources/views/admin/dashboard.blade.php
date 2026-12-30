@extends('layouts.app')
@section('title', 'Dashboard Admin Support')
@section('page-title', 'Dashboard Pusat')

@section('content')
<div class="space-y-6">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label' => 'Total Aset Aktif',   'value' => number_format($stats['total_aset']),      'color' => 'bg-primary-50 text-primary-700',  'ring' => 'ring-primary-200'],
            ['label' => 'Total Entitas',       'value' => $stats['total_entitas'],                  'color' => 'bg-accent-50 text-accent-700',    'ring' => 'ring-accent-200'],
            ['label' => 'Total Departemen',    'value' => $stats['total_departemen'],               'color' => 'bg-blue-50 text-blue-700',        'ring' => 'ring-blue-200'],
            ['label' => 'Total Pengguna',      'value' => $stats['total_pengguna'],                 'color' => 'bg-emerald-50 text-emerald-700',  'ring' => 'ring-emerald-200'],
        ];
        @endphp
        @foreach($cards as $card)
        <div class="bg-white rounded-2xl shadow-card p-5 ring-1 {{ $card['ring'] }}">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">{{ $card['label'] }}</p>
            <p class="text-3xl font-bold {{ $card['color'] }} mt-2">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Pengajuan Pending --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $pending_cards = [
            ['label' => 'Perbaikan Pending',   'value' => $pending['perbaikan'],   'href' => route('admin.verifikasi.perbaikan'),   'color' => 'bg-orange-500'],
            ['label' => 'Peminjaman Pending',  'value' => $pending['peminjaman'],  'href' => '#',                                   'color' => 'bg-blue-500'],
            ['label' => 'Mutasi Pending',      'value' => $pending['mutasi'],      'href' => route('admin.verifikasi.mutasi'),      'color' => 'bg-violet-500'],
            ['label' => 'Penghapusan Pending', 'value' => $pending['penghapusan'], 'href' => route('admin.verifikasi.penghapusan'), 'color' => 'bg-red-500'],
        ];
        @endphp
        @foreach($pending_cards as $pc)
        <a href="{{ $pc['href'] }}"
           class="bg-white rounded-2xl shadow-card p-5 flex items-center justify-between hover:shadow-soft transition-shadow group">
            <div>
                <p class="text-xs font-medium text-slate-500">{{ $pc['label'] }}</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $pc['value'] }}</p>
            </div>
            <div class="w-10 h-10 {{ $pc['color'] }} rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Kondisi Aset --}}
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h3 class="font-semibold text-slate-700 mb-4">Kondisi Aset (Semua Entitas)</h3>
            <div class="space-y-3">
                @php
                $kondisiLabel = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'];
                $kondisiColor = ['baik' => 'bg-emerald-500', 'rusak_ringan' => 'bg-amber-500', 'rusak_berat' => 'bg-red-500'];
                $total = $asetPerKondisi->sum() ?: 1;
                @endphp
                @foreach($kondisiLabel as $key => $label)
                @php $jumlah = $asetPerKondisi[$key] ?? 0; $pct = round(($jumlah / $total) * 100); @endphp
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-600">{{ $label }}</span>
                        <span class="font-semibold text-slate-800">{{ number_format($jumlah) }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="{{ $kondisiColor[$key] }} h-full rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pengajuan Perbaikan Terbaru --}}
        <div class="bg-white rounded-2xl shadow-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-700">Pengajuan Perbaikan Terbaru</h3>
                <a href="{{ route('admin.verifikasi.perbaikan') }}" class="text-xs text-primary-600 hover:underline">Lihat semua</a>
            </div>
            @forelse($pengajuanTerbaru as $p)
            <div class="flex items-start gap-3 py-3 border-b border-slate-50 last:border-0">
                <div class="w-8 h-8 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-700 truncate">{{ $p->aset->nama_aset ?? '-' }}</p>
                    <p class="text-xs text-slate-500">{{ $p->departemenPengaju->nama_departemen ?? '-' }} · {{ $p->tanggal_pengajuan->diffForHumans() }}</p>
                </div>
                <a href="{{ route('admin.verifikasi.perbaikan') }}"
                   class="flex-shrink-0 w-7 h-7 bg-slate-100 hover:bg-primary-100 rounded-lg flex items-center justify-center transition-colors">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            @empty
            <p class="text-sm text-slate-400 py-4 text-center">Tidak ada pengajuan pending</p>
            @endforelse
        </div>
    </div>

    {{-- Aset per Entitas --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <h3 class="font-semibold text-slate-700 mb-4">Jumlah Aset per Entitas</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($asetPerEntitas as $entitas)
            <div class="bg-primary-50 rounded-xl p-4 text-center ring-1 ring-primary-100">
                <p class="text-2xl font-bold text-primary-700">{{ $entitas->jumlah_aset }}</p>
                <p class="text-xs text-slate-600 mt-1 font-medium">{{ $entitas->kode_entitas }}</p>
                <p class="text-xs text-slate-400 truncate" title="{{ $entitas->nama_entitas }}">{{ Str::limit($entitas->nama_entitas, 20) }}</p>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
