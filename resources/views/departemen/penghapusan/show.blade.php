@extends('layouts.app')
@section('title', 'Detail Penghapusan')
@section('page-title', 'Detail Penghapusan Aset')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <a href="{{ route('departemen.penghapusan.index') }}"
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
                <h2 class="font-semibold text-slate-800">{{ $penghapusan->aset->nama_aset ?? '-' }}</h2>
                <p class="text-xs font-mono text-primary-600 mt-0.5">{{ $penghapusan->nomor_berita_acara }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$penghapusan->status] ?? '' }}">
                {{ $statusLabel[$penghapusan->status] ?? $penghapusan->status }}
            </span>
        </div>

        <div class="space-y-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Alasan Penghapusan</p>
                <p class="text-slate-700 bg-slate-50 rounded-xl p-3">{{ $penghapusan->alasan_penghapusan }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Diajukan Oleh</p>
                    <p class="text-slate-700 mt-0.5">{{ $penghapusan->pengaju->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Pengajuan</p>
                    <p class="text-slate-700 mt-0.5">{{ $penghapusan->tanggal_pengajuan->format('d/m/Y H:i') }}</p>
                </div>
                @if($penghapusan->penyetuju)
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Diputuskan Oleh</p>
                    <p class="text-slate-700 mt-0.5">{{ $penghapusan->penyetuju->nama_lengkap }}</p>
                </div>
                @endif
                @if($penghapusan->tanggal_persetujuan)
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Keputusan</p>
                    <p class="text-slate-700 mt-0.5">{{ $penghapusan->tanggal_persetujuan->format('d/m/Y H:i') }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="border-t border-slate-100 mt-5 pt-5 flex flex-wrap gap-3">
            @if($penghapusan->status === 'disetujui')
            <a href="{{ route('departemen.penghapusan.ba', $penghapusan->id_penghapusan) }}"
               class="inline-flex items-center gap-2 text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-4 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Unduh Berita Acara PDF
            </a>
            @endif

            @if($penghapusan->status === 'diajukan')
            <form method="POST" action="{{ route('departemen.penghapusan.destroy', $penghapusan->id_penghapusan) }}"
                  onsubmit="return confirm('Batalkan pengajuan penghapusan ini?')">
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
