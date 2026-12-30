@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Ajukan Peminjaman Aset')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <a href="{{ route('departemen.peminjaman.index', ['tab' => 'cari']) }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Pencarian
    </a>

    @if(!$aset)
        {{-- Aset tidak ditemukan / tidak valid --}}
        <div class="bg-white rounded-2xl shadow-card p-8 text-center">
            <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01M5.07 19H19a2 2 0 001.75-2.75L13.75 4a2 2 0 00-3.5 0L3.25 16.25A2 2 0 005.07 19z"/>
                </svg>
            </div>
            <p class="font-semibold text-slate-800 mb-1">Aset Tidak Tersedia</p>
            <p class="text-sm text-slate-500 mb-5">Aset yang dipilih tidak ditemukan, sudah tidak tersedia, atau milik departemen Anda sendiri.</p>
            <a href="{{ route('departemen.peminjaman.index', ['tab' => 'cari']) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                Cari Aset Lain
            </a>
        </div>
    @else
        {{-- Info aset yang akan dipinjam --}}
        <div class="bg-white rounded-2xl shadow-card p-5">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-3">Aset yang Akan Dipinjam</p>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-semibold text-slate-800">{{ $aset->nama_aset }}</h3>
                        <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full">Tersedia</span>
                    </div>
                    <p class="text-xs font-mono text-primary-600 mt-0.5">{{ $aset->kode_aset }}</p>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-sm text-slate-600">
                        <span>Kategori: <strong>{{ $aset->kategori->nama_kategori ?? '-' }}</strong></span>
                        <span>Kondisi: <strong class="{{ $aset->kondisi === 'baik' ? 'text-emerald-700' : 'text-amber-700' }}">{{ ucfirst($aset->kondisi) }}</strong></span>
                    </div>
                    <div class="mt-1.5 text-sm text-slate-500">
                        Milik:
                        <span class="font-medium text-slate-700">{{ $aset->departemenPemilik->nama_departemen ?? '-' }}</span>
                        @if($aset->departemenPemilik?->entitas)
                            <span class="text-slate-400">· {{ $aset->departemenPemilik->entitas->nama_entitas }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Pengajuan --}}
        <div class="bg-white rounded-2xl shadow-card p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-slate-800">Form Pengajuan Peminjaman</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Isi tanggal peminjaman. Permohonan akan dikirim ke
                    <strong>{{ $aset->departemenPemilik->nama_departemen ?? 'pemilik aset' }}</strong>
                    untuk disetujui.
                </p>
            </div>

            <form method="POST" action="{{ route('departemen.peminjaman.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="id_aset" value="{{ $aset->id_aset }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Mulai Pinjam <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_pinjam"
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none
                                      @error('tanggal_pinjam') border-red-400 @enderror">
                        @error('tanggal_pinjam')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                            Rencana Tanggal Kembali <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_rencana_kembali"
                               value="{{ old('tanggal_rencana_kembali') }}" required
                               class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none
                                      @error('tanggal_rencana_kembali') border-red-400 @enderror">
                        @error('tanggal_rencana_kembali')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Alasan / Keperluan Peminjaman
                    </label>
                    <textarea name="catatan" rows="3"
                              class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none resize-none
                                     @error('catatan') border-red-400 @enderror"
                              placeholder="Jelaskan untuk apa aset ini akan digunakan (opsional)">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
                    <p class="font-medium mb-1">⏳ Alur setelah pengajuan dikirim</p>
                    <ol class="list-decimal list-inside space-y-1 text-amber-700">
                        <li>Notifikasi dikirim ke admin <strong>{{ $aset->departemenPemilik->nama_departemen ?? 'pemilik' }}</strong></li>
                        <li>Mereka akan menyetujui atau menolak pengajuan ini</li>
                        <li>Anda mendapat notifikasi hasil keputusan</li>
                        <li>Surat peminjaman PDF tersedia setelah disetujui</li>
                    </ol>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('departemen.peminjaman.index', ['tab' => 'cari']) }}"
                       class="px-5 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-xl transition-colors">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
