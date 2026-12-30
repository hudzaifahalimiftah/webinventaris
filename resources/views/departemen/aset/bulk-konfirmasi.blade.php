@extends('layouts.app')
@section('title', 'Input Massal Berhasil')
@section('page-title', 'Input Massal Aset')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    {{-- Header sukses --}}
    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6 flex items-start gap-4">
        <div class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-emerald-800">{{ $asetList->count() }} unit aset berhasil ditambahkan!</h2>
            <p class="text-sm text-emerald-600 mt-1">
                Nama: <strong>{{ $namaAset }}</strong> · Kode dari <strong>{{ $asetList->first()->kode_aset }}</strong> s/d <strong>{{ $asetList->last()->kode_aset }}</strong>
            </p>
        </div>
    </div>

    {{-- Daftar kode aset --}}
    <div class="bg-white rounded-2xl shadow-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-700">Daftar Kode Aset yang Dibuat</h3>
            <button onclick="window.print()"
                class="inline-flex items-center gap-2 text-sm border border-slate-200 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-xl transition-colors">
                🖨️ Cetak Label QR Semua
            </button>
        </div>

        <div class="divide-y divide-slate-50">
            @foreach($asetList as $aset)
            <div class="flex items-center gap-4 px-5 py-3 hover:bg-slate-50/70">
                <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="text-primary-700 text-xs font-bold">{{ $loop->iteration }}</span>
                </div>
                <div class="flex-1">
                    <p class="font-mono text-sm font-semibold text-primary-700">{{ $aset->kode_aset }}</p>
                    <p class="text-xs text-slate-500">{{ $aset->nama_aset }} · {{ ucfirst($aset->kondisi) }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('departemen.aset.qrcode', $aset->id_aset) }}" target="_blank"
                       class="text-xs text-primary-600 border border-primary-200 hover:bg-primary-50 px-3 py-1.5 rounded-lg transition-colors">
                        QR Label
                    </a>
                    <a href="{{ route('departemen.aset.show', $aset->id_aset) }}"
                       class="text-xs text-slate-600 border border-slate-200 hover:bg-slate-50 px-3 py-1.5 rounded-lg transition-colors">
                        Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Aksi --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('departemen.aset.create') }}"
           class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
            + Tambah Aset Lagi
        </a>
        <a href="{{ route('departemen.aset.index') }}"
           class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
            Lihat Semua Aset
        </a>
    </div>
</div>

<style>
@media print {
    nav, header, footer, .flex.items-center.gap-3 { display: none !important; }
    .shadow-card { box-shadow: none !important; border: 1px solid #e2e8f0; }
}
</style>
@endsection
