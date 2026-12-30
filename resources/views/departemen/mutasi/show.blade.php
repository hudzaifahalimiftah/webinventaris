@extends('layouts.app')
@section('title', 'Detail Mutasi')
@section('page-title', 'Detail Mutasi Aset')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <a href="{{ route('departemen.mutasi.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    @php
        $statusColor = ['diajukan'=>'bg-yellow-100 text-yellow-700','disetujui'=>'bg-emerald-100 text-emerald-700','ditolak'=>'bg-red-100 text-red-700'];
        $statusLabel = ['diajukan'=>'Menunggu Persetujuan','disetujui'=>'Disetujui','ditolak'=>'Ditolak'];
    @endphp

    <div class="bg-white rounded-2xl shadow-card p-6">
        <div class="flex items-start justify-between mb-5">
            <div>
                <h2 class="font-semibold text-slate-800">{{ $mutasi->aset->nama_aset ?? '-' }}</h2>
                <p class="text-xs font-mono text-primary-600 mt-0.5">{{ $mutasi->nomor_berita_acara }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$mutasi->status] ?? '' }}">
                {{ $statusLabel[$mutasi->status] ?? $mutasi->status }}
            </span>
        </div>

        {{-- Flow visual --}}
        <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-4 mb-5">
            <div class="text-center flex-1">
                <p class="text-xs text-slate-400 font-medium">DARI</p>
                <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $mutasi->departemenAsal->nama_departemen ?? '-' }}</p>
                <p class="text-xs text-slate-400">{{ $mutasi->departemenAsal->entitas->nama_entitas ?? '' }}</p>
            </div>
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
            <div class="text-center flex-1">
                <p class="text-xs text-slate-400 font-medium">KE</p>
                <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $mutasi->departemenTujuan->nama_departemen ?? '-' }}</p>
                <p class="text-xs text-slate-400">{{ $mutasi->departemenTujuan->entitas->nama_entitas ?? '' }}</p>
            </div>
        </div>

        <div class="space-y-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Alasan Mutasi</p>
                <p class="text-slate-700 bg-slate-50 rounded-xl p-3">{{ $mutasi->alasan_mutasi }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Diajukan Oleh</p>
                    <p class="text-slate-700 mt-0.5">{{ $mutasi->pengaju->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Pengajuan</p>
                    <p class="text-slate-700 mt-0.5">{{ $mutasi->tanggal_pengajuan->format('d/m/Y H:i') }}</p>
                </div>
                @if($mutasi->penyetuju)
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Disetujui/Ditolak Oleh</p>
                    <p class="text-slate-700 mt-0.5">{{ $mutasi->penyetuju->nama_lengkap }}</p>
                </div>
                @endif
                @if($mutasi->tanggal_persetujuan)
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Keputusan</p>
                    <p class="text-slate-700 mt-0.5">{{ $mutasi->tanggal_persetujuan->format('d/m/Y H:i') }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="border-t border-slate-100 mt-5 pt-5 flex flex-wrap gap-3">
            {{-- Download BA jika sudah disetujui --}}
            @if($mutasi->status === 'disetujui')
            <a href="{{ route('departemen.mutasi.ba', $mutasi->id_mutasi) }}"
               class="inline-flex items-center gap-2 text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-4 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Unduh Berita Acara PDF
            </a>
            @endif

            {{-- Batalkan jika masih diajukan --}}
            @if($mutasi->status === 'diajukan' && $mutasi->id_departemen_asal === $idDept)
            <form method="POST" action="{{ route('departemen.mutasi.destroy', $mutasi->id_mutasi) }}"
                  onsubmit="return confirm('Batalkan pengajuan mutasi ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-sm text-red-600 border border-red-200 hover:bg-red-50 px-4 py-2.5 rounded-xl transition-colors">
                    Batalkan Pengajuan
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
