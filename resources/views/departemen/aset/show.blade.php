@extends('layouts.app')
@section('title', $aset->nama_aset)
@section('page-title', 'Detail Aset')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    {{-- Back + Actions --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('departemen.aset.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('departemen.aset.qrcode', $aset->id_aset) }}"
               target="_blank"
               class="inline-flex items-center gap-2 text-sm border border-slate-200 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 3.5a.5.5 0 11-1 0 .5.5 0 011 0zM18 7.5a.5.5 0 11-1 0 .5.5 0 011 0zM6.5 20a.5.5 0 11-1 0 .5.5 0 011 0zM6 7.5a.5.5 0 11-1 0 .5.5 0 011 0z"/>
                </svg>
                Cetak QR
            </a>
            @if($aset->status !== 'dihapuskan')
            <a href="{{ route('departemen.aset.edit', $aset->id_aset) }}"
               class="inline-flex items-center gap-2 text-sm bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Foto & QR --}}
        <div class="lg:col-span-1 space-y-4">
            {{-- Foto --}}
            <div class="bg-white rounded-2xl shadow-card p-5">
                @if($aset->foto->count() > 0)
                    <div x-data="{ active: 0 }">
                        <img :src="photos[active]"
                             x-init="photos = @js($aset->foto->map(fn($f) => Storage::url($f->url_foto))->toArray())"
                             class="w-full aspect-square object-cover rounded-xl mb-3">
                        @if($aset->foto->count() > 1)
                        <div class="flex gap-2 overflow-x-auto">
                            @foreach($aset->foto as $i => $foto)
                            <img src="{{ Storage::url($foto->url_foto) }}"
                                 @click="active = {{ $i }}"
                                 :class="active === {{ $i }} ? 'ring-2 ring-primary-500' : 'opacity-60'"
                                 class="w-14 h-14 object-cover rounded-lg cursor-pointer transition-all">
                            @endforeach
                        </div>
                        @endif
                    </div>
                @else
                    <div class="aspect-square bg-primary-50 rounded-xl flex flex-col items-center justify-center">
                        <svg class="w-12 h-12 text-primary-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                        </svg>
                        <p class="text-sm text-slate-400 mt-2">Tidak ada foto</p>
                    </div>
                @endif
            </div>

            {{-- QR Code --}}
            <div class="bg-white rounded-2xl shadow-card p-5 text-center">
                <div class="flex justify-center mb-3">
                    {!! $qrCode !!}
                </div>
                <p class="font-mono text-sm font-semibold text-slate-700">{{ $aset->kode_aset }}</p>
                <p class="text-xs text-slate-400 mt-1">Scan untuk identifikasi aset</p>
            </div>
        </div>

        {{-- Detail Info --}}
        <div class="lg:col-span-2 space-y-4">
            {{-- Info Utama --}}
            <div class="bg-white rounded-2xl shadow-card p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">{{ $aset->nama_aset }}</h2>
                        <p class="text-sm text-slate-500 mt-0.5">{{ $aset->kategori->nama_kategori ?? '-' }}</p>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        @php
                            $kondisiColor = ['baik'=>'bg-emerald-100 text-emerald-700', 'rusak_ringan'=>'bg-amber-100 text-amber-700', 'rusak_berat'=>'bg-red-100 text-red-700'];
                            $statusColor  = ['tersedia'=>'bg-blue-100 text-blue-700', 'dipinjam'=>'bg-orange-100 text-orange-700', 'dalam_perbaikan'=>'bg-purple-100 text-purple-700', 'dihapuskan'=>'bg-slate-100 text-slate-500'];
                            $kondisiLabel = ['baik'=>'Baik', 'rusak_ringan'=>'Rusak Ringan', 'rusak_berat'=>'Rusak Berat'];
                            $statusLabel  = ['tersedia'=>'Tersedia', 'dipinjam'=>'Dipinjam', 'dalam_perbaikan'=>'Dalam Perbaikan', 'dihapuskan'=>'Dihapuskan'];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $kondisiColor[$aset->kondisi] ?? '' }}">
                            {{ $kondisiLabel[$aset->kondisi] ?? $aset->kondisi }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor[$aset->status] ?? '' }}">
                            {{ $statusLabel[$aset->status] ?? $aset->status }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Merk</p>
                        <p class="text-slate-700 font-medium mt-0.5">{{ $aset->merk ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Nomor Seri</p>
                        <p class="text-slate-700 font-mono mt-0.5">{{ $aset->nomor_seri ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Lokasi / Ruangan</p>
                        <p class="text-slate-700 mt-0.5">{{ $aset->ruangan->nama_ruangan ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Departemen</p>
                        <p class="text-slate-700 mt-0.5">{{ $aset->departemenPemilik->nama_departemen ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Tanggal Perolehan</p>
                        <p class="text-slate-700 mt-0.5">{{ $aset->tanggal_perolehan ? $aset->tanggal_perolehan->format('d/m/Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Harga Perolehan</p>
                        <p class="text-slate-700 mt-0.5">{{ $aset->harga_perolehan ? 'Rp ' . number_format($aset->harga_perolehan, 0, ',', '.') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Sumber Aset</p>
                        <p class="text-slate-700 mt-0.5">{{ $aset->sumberAset->nama_sumber_aset ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Nilai Buku Sekarang</p>
                        <p class="text-slate-700 font-semibold mt-0.5">
                            {{ $aset->nilai_buku !== null ? 'Rp ' . number_format($aset->nilai_buku, 0, ',', '.') : '-' }}
                        </p>
                    </div>
                    @if($aset->keterangan)
                    <div class="col-span-2">
                        <p class="text-slate-400 text-xs uppercase tracking-wide font-medium">Keterangan</p>
                        <p class="text-slate-700 mt-0.5">{{ $aset->keterangan }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Aksi Cepat --}}
            @if($aset->status !== 'dihapuskan')
            <div class="bg-white rounded-2xl shadow-card p-5">
                <p class="text-sm font-semibold text-slate-700 mb-3">Aksi</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('departemen.perbaikan.create', ['id_aset' => $aset->id_aset]) }}"
                       class="inline-flex items-center gap-2 text-sm bg-orange-50 text-orange-700 border border-orange-200 hover:bg-orange-100 px-4 py-2 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                        </svg>
                        Ajukan Perbaikan
                    </a>
                    <a href="{{ route('departemen.peminjaman.create', ['id_aset' => $aset->id_aset]) }}"
                       class="inline-flex items-center gap-2 text-sm bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 px-4 py-2 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        Ajukan Peminjaman
                    </a>
                    <a href="{{ route('departemen.mutasi.create', ['id_aset' => $aset->id_aset]) }}"
                       class="inline-flex items-center gap-2 text-sm bg-violet-50 text-violet-700 border border-violet-200 hover:bg-violet-100 px-4 py-2 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Ajukan Mutasi
                    </a>
                    <a href="{{ route('departemen.penghapusan.create', ['id_aset' => $aset->id_aset]) }}"
                       class="inline-flex items-center gap-2 text-sm bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Ajukan Penghapusan
                    </a>
                </div>
            </div>
            @endif

            {{-- Riwayat Timeline --}}
            <div class="bg-white rounded-2xl shadow-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm font-semibold text-slate-700">Riwayat Aset</p>
                    <a href="{{ route('departemen.aset.riwayat', $aset->id_aset) }}"
                       class="text-xs text-primary-600 hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse($aset->riwayat->take(5) as $r)
                    @php
                        $icons = ['input'=>'🟢','edit'=>'✏️','perbaikan'=>'🔧','peminjaman'=>'↔️','mutasi'=>'🔄','penghapusan'=>'🗑️','opname'=>'📋'];
                    @endphp
                    <div class="flex items-start gap-3">
                        <span class="text-lg flex-shrink-0 mt-0.5">{{ $icons[$r->jenis_aktivitas] ?? '📌' }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-slate-700">{{ $r->keterangan }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">
                                {{ $r->pengguna->nama_lengkap ?? '-' }} · {{ $r->dibuat_pada->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 text-center py-4">Belum ada riwayat</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
