@extends('layouts.app')
@section('title', 'Dashboard Departemen')
@section('page-title', 'Dashboard Departemen')

@section('content')
<div class="space-y-6">

    {{-- ─── Stat Cards ─── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label' => 'Total Aset',       'value' => number_format($stats['total_aset']),    'color' => 'text-primary-700',  'bg' => 'bg-primary-50',  'ring' => 'ring-primary-200',  'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['label' => 'Kondisi Baik',     'value' => number_format($stats['aset_baik']),     'color' => 'text-emerald-700',  'bg' => 'bg-emerald-50',  'ring' => 'ring-emerald-200',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Perlu Perhatian',  'value' => number_format($stats['aset_rusak']),    'color' => 'text-amber-700',    'bg' => 'bg-amber-50',    'ring' => 'ring-amber-200',    'icon' => 'M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Sedang Dipinjam',  'value' => number_format($stats['aset_dipinjam']), 'color' => 'text-blue-700',     'bg' => 'bg-blue-50',     'ring' => 'ring-blue-200',     'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
        ];
        @endphp
        @foreach($cards as $card)
        <div class="bg-white rounded-2xl shadow-card ring-1 {{ $card['ring'] }} p-5 flex flex-col gap-3
                    hover:shadow-card-hover hover:-translate-y-0.5 transition-all duration-200">
            <div class="w-10 h-10 {{ $card['bg'] }} rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 {{ $card['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">{{ $card['label'] }}</p>
                <p class="text-3xl font-bold {{ $card['color'] }} mt-1 leading-none">{{ $card['value'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ─── Pengajuan Pending ─── --}}
    @if($pending['perbaikan'] > 0 || $pending['peminjaman'] > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if($pending['perbaikan'] > 0)
        <a href="{{ route('departemen.perbaikan.index') }}"
           class="bg-orange-50 border border-orange-200 rounded-2xl p-4 flex items-center gap-4
                  hover:bg-orange-100 hover:border-orange-300 transition-all duration-150 group">
            <div class="w-11 h-11 bg-orange-500 rounded-xl flex items-center justify-center flex-shrink-0
                        group-hover:scale-105 transition-transform duration-150">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-orange-800">{{ $pending['perbaikan'] }} Pengajuan Perbaikan</p>
                <p class="text-xs text-orange-600 mt-0.5">Menunggu verifikasi Admin Support</p>
            </div>
        </a>
        @endif
        @if($pending['peminjaman'] > 0)
        <a href="{{ route('departemen.peminjaman.index', ['tab' => 'masuk']) }}"
           class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-center gap-4
                  hover:bg-blue-100 hover:border-blue-300 transition-all duration-150 group">
            <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center flex-shrink-0
                        group-hover:scale-105 transition-transform duration-150">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-blue-800">{{ $pending['peminjaman'] }} Permintaan Peminjaman</p>
                <p class="text-xs text-blue-600 mt-0.5">Menunggu persetujuan Anda</p>
            </div>
        </a>
        @endif
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ─── Kondisi Aset ─── --}}
        <div class="bg-white rounded-2xl shadow-card p-6">
            <h3 class="font-semibold text-slate-700 mb-5">Kondisi Aset Departemen</h3>
            <div class="space-y-4">
                @php
                $kondisiLabel = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'];
                $kondisiColor = ['baik' => 'bg-emerald-500', 'rusak_ringan' => 'bg-amber-500', 'rusak_berat' => 'bg-red-500'];
                $kondisiText  = ['baik' => 'text-emerald-700', 'rusak_ringan' => 'text-amber-700', 'rusak_berat' => 'text-red-700'];
                $total = $asetPerKondisi->sum() ?: 1;
                @endphp
                @foreach($kondisiLabel as $key => $label)
                @php $jumlah = $asetPerKondisi[$key] ?? 0; $pct = round(($jumlah / $total) * 100); @endphp
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-slate-600 font-medium">{{ $label }}</span>
                        <span class="{{ $kondisiText[$key] }} font-semibold">
                            {{ $jumlah }}
                            <span class="text-slate-400 font-normal text-xs">({{ $pct }}%)</span>
                        </span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="{{ $kondisiColor[$key] }} h-full rounded-full transition-all duration-500"
                             style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ─── Maintenance Jatuh Tempo ─── --}}
        <div class="bg-white rounded-2xl shadow-card p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-slate-700">Maintenance Jatuh Tempo</h3>
                <a href="{{ route('departemen.maintenance.index', ['filter' => 'jatuh_tempo']) }}"
                   class="text-xs font-medium text-primary-600 hover:text-primary-800 transition-colors">
                    Lihat semua →
                </a>
            </div>
            @forelse($maintenanceJatuhTempo as $m)
            <a href="{{ route('departemen.maintenance.show', $m->id_jadwal) }}"
               class="flex items-center gap-3 py-3 border-b border-slate-50 last:border-0
                      hover:bg-slate-50 -mx-2 px-2 rounded-xl transition-colors duration-100 group">
                <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-700 truncate group-hover:text-primary-700 transition-colors">
                        {{ $m->aset->nama_aset ?? '-' }}
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $m->jenis_maintenance }}
                        · <span class="{{ $m->tanggal_berikutnya->isPast() ? 'text-red-600 font-medium' : 'text-amber-600' }}">
                            {{ $m->tanggal_berikutnya->format('d/m/Y') }}
                          </span>
                    </p>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-primary-400 transition-colors flex-shrink-0"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @empty
            <div class="empty-state py-10">
                <div class="empty-state-icon bg-emerald-50 w-14 h-14">
                    <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="empty-state-title">Semua Jadwal Aman</p>
                <p class="empty-state-desc">Tidak ada jadwal maintenance yang jatuh tempo dalam 7 hari ke depan.</p>
                <a href="{{ route('departemen.maintenance.index') }}"
                   class="text-sm font-medium text-primary-600 hover:text-primary-800 transition-colors">
                    Kelola semua jadwal →
                </a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ─── Peminjaman Terlambat ─── --}}
    @if($peminjamanTerlambat->count() > 0)
    <div class="bg-white rounded-2xl shadow-card p-6 ring-1 ring-red-200">
        <h3 class="font-semibold text-red-700 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/>
            </svg>
            Peminjaman Terlambat Dikembalikan
        </h3>
        <div class="space-y-2">
            @foreach($peminjamanTerlambat as $pm)
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-xl
                        hover:bg-red-100 transition-colors duration-100">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-slate-700">{{ $pm->aset->nama_aset ?? '-' }}</p>
                    <p class="text-xs text-red-600 mt-0.5">
                        Rencana kembali: {{ $pm->tanggal_rencana_kembali->format('d M Y') }}
                        · <span class="font-semibold">{{ $pm->tanggal_rencana_kembali->diffForHumans() }}</span>
                    </p>
                </div>
                <a href="{{ route('departemen.peminjaman.show', $pm) }}"
                   class="flex-shrink-0 ml-3 text-xs font-medium text-primary-600 hover:text-primary-800
                          border border-primary-200 hover:border-primary-300 px-3 py-1.5 rounded-lg transition-colors">
                    Detail
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
