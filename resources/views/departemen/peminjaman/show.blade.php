@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman Aset')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    @php
        $isPemilik = $peminjaman->id_departemen_pemilik === $idDept;
        $tabKembali = $isPemilik ? 'masuk' : 'saya';
    @endphp

    <a href="{{ route('departemen.peminjaman.index', ['tab' => $tabKembali]) }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        {{ $isPemilik ? 'Kembali ke Permintaan Masuk' : 'Kembali ke Peminjaman Saya' }}
    </a>

    @php
        $statusColor = [
            'diajukan'    => 'bg-yellow-100 text-yellow-700',
            'disetujui'   => 'bg-blue-100 text-blue-700',
            'ditolak'     => 'bg-red-100 text-red-700',
            'dipinjam'    => 'bg-orange-100 text-orange-700',
            'dikembalikan'=> 'bg-emerald-100 text-emerald-700',
        ];
        $statusLabel = [
            'diajukan'    => 'Menunggu Persetujuan',
            'disetujui'   => 'Disetujui',
            'ditolak'     => 'Ditolak',
            'dipinjam'    => 'Sedang Dipinjam',
            'dikembalikan'=> 'Sudah Dikembalikan',
        ];
        $terlambat = in_array($peminjaman->status, ['disetujui', 'dipinjam'])
                  && $peminjaman->tanggal_rencana_kembali < now()->toDateString();
    @endphp

    {{-- Konteks peran untuk user saat ini --}}
    <div class="flex items-center gap-2 text-sm">
        <span class="px-3 py-1 rounded-full font-medium
            {{ $isPemilik ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }}">
            {{ $isPemilik ? '↙ Aset Anda yang Diminta' : '↗ Pengajuan dari Anda' }}
        </span>
    </div>

    {{-- Card detail --}}
    <div class="bg-white rounded-2xl shadow-card p-6">
        <div class="flex items-start justify-between mb-5 gap-3">
            <div>
                <h2 class="font-semibold text-slate-800 text-base">{{ $peminjaman->aset->nama_aset ?? '-' }}</h2>
                <p class="text-xs font-mono text-primary-600 mt-0.5">{{ $peminjaman->nomor_surat_peminjaman }}</p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                @if($terlambat)
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">⚠ Terlambat</span>
                @endif
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$peminjaman->status] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ $statusLabel[$peminjaman->status] ?? $peminjaman->status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Pemilik Aset</p>
                <p class="text-slate-700 mt-0.5 font-medium">{{ $peminjaman->departemenPemilik->nama_departemen ?? '-' }}</p>
                <p class="text-xs text-slate-400">{{ $peminjaman->departemenPemilik->entitas->nama_entitas ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Peminjam</p>
                <p class="text-slate-700 mt-0.5 font-medium">{{ $peminjaman->departemenPeminjam->nama_departemen ?? '-' }}</p>
                <p class="text-xs text-slate-400">{{ $peminjaman->departemenPeminjam->entitas->nama_entitas ?? '' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Tanggal Pinjam</p>
                <p class="text-slate-700 mt-0.5">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Rencana Kembali</p>
                <p class="font-medium mt-0.5 {{ $terlambat ? 'text-red-600' : 'text-slate-700' }}">
                    {{ $peminjaman->tanggal_rencana_kembali->format('d M Y') }}
                    @if($terlambat)
                        <span class="text-xs font-normal">({{ $peminjaman->tanggal_rencana_kembali->diffForHumans() }})</span>
                    @endif
                </p>
            </div>
            @if($peminjaman->tanggal_kembali_aktual)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Dikembalikan Pada</p>
                <p class="text-emerald-700 font-medium mt-0.5">{{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Kondisi Saat Pinjam</p>
                <p class="text-slate-700 mt-0.5">{{ $peminjaman->kondisi_saat_pinjam ?? '-' }}</p>
            </div>
            @if($peminjaman->kondisi_saat_kembali)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Kondisi Saat Kembali</p>
                <p class="text-slate-700 mt-0.5">{{ $peminjaman->kondisi_saat_kembali }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">Diajukan Oleh</p>
                <p class="text-slate-700 mt-0.5">{{ $peminjaman->pengaju->nama_lengkap ?? '-' }}</p>
            </div>
            @if($peminjaman->penyetuju)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">
                    {{ $peminjaman->status === 'ditolak' ? 'Ditolak Oleh' : 'Disetujui Oleh' }}
                </p>
                <p class="text-slate-700 mt-0.5">{{ $peminjaman->penyetuju->nama_lengkap }}</p>
            </div>
            @endif
            @if($peminjaman->catatan)
            <div class="col-span-2">
                <p class="text-xs text-slate-400 uppercase tracking-wide font-medium">
                    {{ $peminjaman->status === 'ditolak' ? 'Alasan Penolakan' : 'Catatan / Keperluan' }}
                </p>
                <p class="text-slate-700 mt-1 bg-slate-50 rounded-xl p-3 text-sm leading-relaxed">{{ $peminjaman->catatan }}</p>
            </div>
            @endif
        </div>

        {{-- =============================== --}}
        {{-- Tombol Aksi                      --}}
        {{-- =============================== --}}
        <div class="border-t border-slate-100 mt-6 pt-5 space-y-4">

            {{-- Setujui / Tolak — hanya pemilik saat status 'diajukan' --}}
            @if($isPemilik && $peminjaman->status === 'diajukan')
            <div x-data="{ tolakOpen: false }" class="space-y-3">
                <p class="text-sm font-medium text-slate-700">
                    Departemen <strong>{{ $peminjaman->departemenPeminjam->nama_departemen }}</strong>
                    mengajukan peminjaman aset ini. Setujui atau tolak:
                </p>
                <div class="flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('departemen.peminjaman.setujui', $peminjaman->id_peminjaman) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Setujui Peminjaman
                        </button>
                    </form>
                    <button type="button" @click="tolakOpen = !tolakOpen"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Tolak
                    </button>
                </div>

                {{-- Form alasan penolakan --}}
                <div x-show="tolakOpen" x-transition class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <form method="POST" action="{{ route('departemen.peminjaman.tolak', $peminjaman->id_peminjaman) }}"
                          class="space-y-3">
                        @csrf
                        <label class="block text-sm font-medium text-red-700">Alasan Penolakan (opsional)</label>
                        <textarea name="alasan" rows="3"
                                  class="w-full px-4 py-2.5 text-sm border border-red-200 rounded-xl focus:ring-2 focus:ring-red-300 outline-none resize-none bg-white"
                                  placeholder="Tuliskan alasan penolakan agar peminjam mengetahuinya..."></textarea>
                        <button type="submit"
                                class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl transition-colors">
                            Konfirmasi Penolakan
                        </button>
                    </form>
                </div>
            </div>
            @endif

            {{-- Kembalikan — pemilik atau peminjam saat status 'dipinjam' --}}
            @if($peminjaman->status === 'dipinjam' && ($isPemilik || $peminjaman->id_departemen_peminjam === $idDept))
            <div x-data="{ open: false }">
                <button type="button" @click="open = !open"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                    Kembalikan Aset
                </button>
                <div x-show="open" x-transition class="mt-3 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                    <form method="POST" action="{{ route('departemen.peminjaman.kembalikan', $peminjaman->id_peminjaman) }}"
                          class="space-y-3">
                        @csrf
                        <label class="block text-sm font-medium text-slate-700">
                            Kondisi Aset Saat Dikembalikan <span class="text-red-500">*</span>
                        </label>
                        <select name="kondisi_saat_kembali" required
                                class="w-full px-4 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-300 outline-none bg-white">
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                        <button type="submit"
                                class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-xl transition-colors">
                            Konfirmasi Pengembalian
                        </button>
                    </form>
                </div>
            </div>
            @endif

            {{-- Unduh Surat PDF --}}
            @if(in_array($peminjaman->status, ['dipinjam', 'dikembalikan']))
            <a href="{{ route('departemen.peminjaman.surat', $peminjaman->id_peminjaman) }}"
               class="inline-flex items-center gap-2 text-sm text-primary-600 border border-primary-200 hover:bg-primary-50 px-4 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Unduh Surat Peminjaman PDF
            </a>
            @endif

            {{-- Info menunggu: bagi peminjam saat status 'diajukan' --}}
            @if(!$isPemilik && $peminjaman->status === 'diajukan')
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
                <p class="font-medium">⏳ Menunggu Persetujuan</p>
                <p class="mt-1">
                    Pengajuan ini sedang menunggu persetujuan dari
                    <strong>{{ $peminjaman->departemenPemilik->nama_departemen ?? 'pemilik aset' }}</strong>.
                    Anda akan mendapat notifikasi setelah ada keputusan.
                </p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
