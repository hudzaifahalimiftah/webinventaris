@extends('layouts.app')
@section('title', 'Detail Perbaikan')
@section('page-title', 'Detail Pengajuan Perbaikan')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">
    <a href="{{ route('departemen.perbaikan.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    <div class="bg-white rounded-2xl shadow-card p-6">
        @php
            $statusColor = ['diajukan'=>'bg-yellow-100 text-yellow-700','diverifikasi'=>'bg-blue-100 text-blue-700','ditolak'=>'bg-red-100 text-red-700','dalam_perbaikan'=>'bg-orange-100 text-orange-700','selesai'=>'bg-emerald-100 text-emerald-700'];
            $statusLabel = ['diajukan'=>'Diajukan','diverifikasi'=>'Diverifikasi','ditolak'=>'Ditolak','dalam_perbaikan'=>'Dalam Perbaikan','selesai'=>'Selesai'];
        @endphp

        <div class="flex items-start justify-between mb-5">
            <div>
                <h2 class="font-semibold text-slate-800">{{ $perbaikan->aset->nama_aset ?? '-' }}</h2>
                <p class="text-xs font-mono text-primary-600 mt-0.5">{{ $perbaikan->aset->kode_aset ?? '' }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$perbaikan->status] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $statusLabel[$perbaikan->status] ?? $perbaikan->status }}
            </span>
        </div>

        <div class="space-y-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Deskripsi Kerusakan</p>
                <p class="text-slate-700 bg-slate-50 rounded-xl p-3">{{ $perbaikan->deskripsi_kerusakan }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Estimasi Biaya</p>
                    <p class="text-slate-700 font-medium mt-0.5">
                        {{ $perbaikan->estimasi_biaya ? 'Rp '.number_format($perbaikan->estimasi_biaya,0,',','.') : '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Biaya Aktual</p>
                    <p class="text-slate-700 font-medium mt-0.5">
                        {{ $perbaikan->biaya_aktual ? 'Rp '.number_format($perbaikan->biaya_aktual,0,',','.') : '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Diajukan Oleh</p>
                    <p class="text-slate-700 mt-0.5">{{ $perbaikan->pengaju->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Pengajuan</p>
                    <p class="text-slate-700 mt-0.5">{{ $perbaikan->tanggal_pengajuan->format('d/m/Y H:i') }}</p>
                </div>
                @if($perbaikan->vendor_teknisi)
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Vendor / Teknisi</p>
                    <p class="text-slate-700 mt-0.5">{{ $perbaikan->vendor_teknisi }}</p>
                </div>
                @endif
                @if($perbaikan->tanggal_selesai)
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Selesai</p>
                    <p class="text-slate-700 mt-0.5">{{ $perbaikan->tanggal_selesai->format('d/m/Y') }}</p>
                </div>
                @endif
            </div>

            @if($perbaikan->catatan_verifikasi)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium mb-1">Catatan Verifikasi</p>
                <p class="text-slate-700 bg-blue-50 border border-blue-100 rounded-xl p-3">{{ $perbaikan->catatan_verifikasi }}</p>
            </div>
            @endif
        </div>

        {{-- Foto Kerusakan --}}
        @php
            $fotoKerusakan = $perbaikan->aset->foto->where('jenis_foto', 'kerusakan');
        @endphp
        @if($fotoKerusakan->count() > 0)
        <div class="border-t border-slate-100 mt-5 pt-5">
            <p class="text-sm font-medium text-slate-700 mb-3">Foto Kerusakan</p>
            <div class="flex flex-wrap gap-3">
                @foreach($fotoKerusakan as $foto)
                    <a href="{{ Storage::url($foto->url_foto) }}" target="_blank">
                        <img src="{{ Storage::url($foto->url_foto) }}" class="w-20 h-20 object-cover rounded-xl border border-slate-200 hover:opacity-80 transition-opacity">
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Batalkan (jika masih diajukan) --}}
        @if($perbaikan->status === 'diajukan')
        <div class="border-t border-slate-100 mt-5 pt-5">
            <form method="POST" action="{{ route('departemen.perbaikan.destroy', $perbaikan->id_pengajuan) }}"
                  onsubmit="return confirm('Batalkan pengajuan perbaikan ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="text-sm text-red-600 hover:text-red-800 border border-red-200 hover:bg-red-50 px-4 py-2 rounded-xl transition-colors">
                    Batalkan Pengajuan
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
