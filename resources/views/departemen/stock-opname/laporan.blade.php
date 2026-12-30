@extends('layouts.app')
@section('title', 'Laporan Stock Opname')
@section('page-title', 'Laporan Stock Opname')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('departemen.stock-opname.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <button onclick="window.print()"
            class="inline-flex items-center gap-2 text-sm border border-slate-200 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-xl transition-colors">
            🖨️ Cetak Laporan
        </button>
    </div>

    {{-- Ringkasan --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <h2 class="font-semibold text-slate-800 text-lg mb-1">{{ $sesi->nama_sesi }}</h2>
        <p class="text-sm text-slate-500 mb-5">
            {{ $sesi->tanggal_mulai->format('d/m/Y') }}
            @if($sesi->tanggal_selesai) – {{ $sesi->tanggal_selesai->format('d/m/Y') }} @endif
            · Dibuat oleh {{ $sesi->pembuat->nama_lengkap ?? '-' }}
        </p>

        <div class="grid grid-cols-3 gap-4">
            <div class="bg-emerald-50 rounded-xl p-4 text-center ring-1 ring-emerald-100">
                <p class="text-2xl font-bold text-emerald-700">{{ $ditemukan->count() }}</p>
                <p class="text-xs text-emerald-600 font-medium mt-1">Ditemukan</p>
            </div>
            <div class="bg-amber-50 rounded-xl p-4 text-center ring-1 ring-amber-100">
                <p class="text-2xl font-bold text-amber-700">{{ $tidakDitemukan->count() }}</p>
                <p class="text-xs text-amber-600 font-medium mt-1">Tidak Ditemukan</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 text-center ring-1 ring-red-100">
                <p class="text-2xl font-bold text-red-700">{{ $tidakTerdaftar->count() }}</p>
                <p class="text-xs text-red-600 font-medium mt-1">Tidak Terdaftar</p>
            </div>
        </div>
    </div>

    {{-- Ditemukan --}}
    @if($ditemukan->count() > 0)
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
            <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
            <h3 class="font-semibold text-slate-700">Ditemukan ({{ $ditemukan->count() }})</h3>
        </div>
        <div class="divide-y divide-slate-50">
            @foreach($ditemukan as $d)
            <div class="flex items-center gap-4 px-5 py-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-700">{{ $d->aset->nama_aset ?? '-' }}</p>
                    <p class="text-xs text-slate-400 font-mono">{{ $d->aset->kode_aset ?? '-' }}</p>
                </div>
                <span class="text-xs bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full">{{ $d->kondisi_ditemukan ?? '-' }}</span>
                <span class="text-xs text-slate-400">{{ $d->dipindai_pada->format('H:i') }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Tidak Ditemukan --}}
    @if($tidakDitemukan->count() > 0)
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-amber-100 flex items-center gap-2">
            <span class="w-3 h-3 bg-amber-500 rounded-full"></span>
            <h3 class="font-semibold text-slate-700">Tidak Ditemukan ({{ $tidakDitemukan->count() }})</h3>
        </div>
        <div class="divide-y divide-slate-50">
            @foreach($tidakDitemukan as $d)
            <div class="flex items-center gap-4 px-5 py-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-700">{{ $d->aset->nama_aset ?? '-' }}</p>
                    <p class="text-xs text-slate-400 font-mono">{{ $d->aset->kode_aset ?? '-' }}</p>
                </div>
                <span class="text-xs bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full">Tidak Ditemukan</span>
                @if($d->catatan)
                <span class="text-xs text-slate-400">{{ $d->catatan }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Tidak Terdaftar --}}
    @if($tidakTerdaftar->count() > 0)
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="px-5 py-4 border-b border-red-100 flex items-center gap-2">
            <span class="w-3 h-3 bg-red-500 rounded-full"></span>
            <h3 class="font-semibold text-slate-700">Tidak Terdaftar ({{ $tidakTerdaftar->count() }})</h3>
        </div>
        <div class="divide-y divide-slate-50">
            @foreach($tidakTerdaftar as $d)
            <div class="flex items-center gap-4 px-5 py-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-700">{{ $d->catatan ?? 'Kode tidak dikenal' }}</p>
                </div>
                <span class="text-xs bg-red-100 text-red-700 px-2.5 py-1 rounded-full">Tidak Terdaftar</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
@media print {
    nav, header, footer, a, button { display: none !important; }
    .shadow-card { box-shadow: none !important; border: 1px solid #e2e8f0; }
}
</style>
@endsection
